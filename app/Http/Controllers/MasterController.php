<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MasterController extends Controller
{
    // Batasi hanya tabel yang kamu izinkan
    private array $allowedTables = [
        'user',
        'level',
        'kelas',
        'jurusan',
        'rombel',
        'siswa',
        'guru',
        'ekskul',
        'jadwal',
        'pendaftaran',
        'absensi',
    ];

    private function requireLogin()
    {
        if (!session('user_id')) {
            return redirect()->route('login')->with('error', 'Silakan login dulu.');
        }
        return null;
    }

    private function currentUser()
    {
        $id = session('user_id');
        if (!$id) return null;
        return DB::table('user')->where('id_user', $id)->first();
    }

    private function ensureAllowed(string $table): void
    {
        if (!in_array($table, $this->allowedTables, true)) {
            abort(404, 'Tabel tidak diizinkan.');
        }
    }

    private function tableExists(string $table): bool
    {
        $db = DB::getDatabaseName();
        return DB::table('information_schema.tables')
            ->where('table_schema', $db)
            ->where('table_name', $table)
            ->exists();
    }

    private function getPrimaryKey(string $table): string
    {
        // ambil primary key dari information_schema
        $db = DB::getDatabaseName();

        $pk = DB::table('information_schema.KEY_COLUMN_USAGE')
            ->where('TABLE_SCHEMA', $db)
            ->where('TABLE_NAME', $table)
            ->whereNotNull('CONSTRAINT_NAME')
            ->where('CONSTRAINT_NAME', 'PRIMARY')
            ->value('COLUMN_NAME');

        // fallback: cari kolom yang diawali id_
        if (!$pk) {
            $cols = DB::select("SHOW COLUMNS FROM `$table`");
            foreach ($cols as $c) {
                if (Str::startsWith($c->Field, 'id_')) return $c->Field;
            }
        }

        return $pk ?: 'id';
    }

    private function getColumns(string $table): array
    {
        // return array of objects {Field, Type, Null, Key, Default, Extra}
        return DB::select("SHOW COLUMNS FROM `$table`");
    }

    private function detectDisplayColumn(string $table, string $pk): string
    {
        $cols = $this->getColumns($table);

        // prefer kolom "nama_*" atau "nama"
        foreach ($cols as $c) {
            if ($c->Field === $pk) continue;
            if (preg_match('/^nama(_.+)?$/i', $c->Field)) return $c->Field;
            if (preg_match('/^nama_/i', $c->Field)) return $c->Field;
        }

        // else first varchar/text-ish
        foreach ($cols as $c) {
            if ($c->Field === $pk) continue;
            if (Str::contains(strtolower($c->Type), ['varchar', 'text', 'char'])) return $c->Field;
        }

        // fallback pk
        return $pk;
    }

    private function buildFieldMeta(string $table): array
    {
        $pk = $this->getPrimaryKey($table);
        $cols = $this->getColumns($table);

        // deteksi foreign-key style: id_xxx -> tabel xxx (kalau ada)
        $fkOptions = []; // col => ['table' => ..., 'pk' => ..., 'label' => ..., 'rows' => ...]
        foreach ($cols as $c) {
            $col = $c->Field;
            if ($col === $pk) continue;

            if (Str::startsWith($col, 'id_')) {
                $refTable = Str::after($col, 'id_');
                if ($this->tableExists($refTable)) {
                    $refPk = $this->getPrimaryKey($refTable);
                    $labelCol = $this->detectDisplayColumn($refTable, $refPk);

                    $rows = DB::table($refTable)
                        ->select([$refPk, $labelCol])
                        ->orderBy($labelCol)
                        ->get();

                    $fkOptions[$col] = [
                        'table' => $refTable,
                        'pk'    => $refPk,
                        'label' => $labelCol,
                        'rows'  => $rows,
                    ];
                }
            }
        }

        // build fields (exclude pk + auto increment)
        $fields = [];
        foreach ($cols as $c) {
            if ($c->Field === $pk) continue;

            // skip auto columns if any
            if (Str::contains(strtolower($c->Extra), 'auto_increment')) continue;

            $fields[] = [
                'name'    => $c->Field,
                'type'    => strtolower($c->Type),
                'nullable'=> ($c->Null === 'YES'),
                'default' => $c->Default,
                'is_fk'   => array_key_exists($c->Field, $fkOptions),
            ];
        }

        return [
            'pk' => $pk,
            'columns' => $cols,
            'fields' => $fields,
            'fkOptions' => $fkOptions,
        ];
    }

    public function inputTypeFromSql(string $sqlType): string
    {
        $t = strtolower($sqlType);

        if (Str::contains($t, 'tinyint(1)')) return 'checkbox';
        if (Str::contains($t, 'int')) return 'number';
        if (Str::contains($t, 'date') && !Str::contains($t, 'datetime') && !Str::contains($t, 'timestamp')) return 'date';
        if (Str::contains($t, 'time')) return 'time';
        if (Str::contains($t, 'text')) return 'textarea';
        if (Str::contains($t, 'varchar') || Str::contains($t, 'char')) return 'text';

        return 'text';
    }

    private function validateByType(array $fields): array
    {
        $rules = [];
        foreach ($fields as $f) {
            $name = $f['name'];
            $type = $f['type'];
            $nullable = $f['nullable'];

            $r = [];
            $r[] = $nullable ? 'nullable' : 'required';

            if (Str::contains($type, 'int')) $r[] = 'integer';
            if (Str::contains($type, 'date')) $r[] = 'date';

            // untuk time, biarkan string (format HH:MM:SS)
            // $r[] = 'date_format:H:i:s' kadang bikin ribet kalau input "HH:MM"
            $rules[$name] = $r;
        }
        return $rules;
    }

    private function normalizePayload(Request $request, string $table, array $meta, bool $isUpdate = false): array
    {
        $payload = [];
        foreach ($meta['fields'] as $f) {
            $col = $f['name'];
            $sqlType = $f['type'];

            // checkbox tinyint(1)
            if (Str::contains($sqlType, 'tinyint(1)')) {
                $payload[$col] = $request->has($col) ? 1 : 0;
                continue;
            }

            // password khusus tabel user: pakai md5 biar sesuai login md5 kamu
            if ($table === 'user' && $col === 'password') {
                $val = (string) $request->input($col, '');
                if ($isUpdate && $val === '') {
                    // kalau edit dan password kosong -> jangan update password
                    continue;
                }
                // jika user input sudah 32 char (md5), simpan apa adanya; kalau belum, md5-kan
                $payload[$col] = (strlen($val) === 32) ? $val : md5($val);
                continue;
            }

            $payload[$col] = $request->input($col);
        }

        return $payload;
    }

    public function index(string $table)
    {
        if ($redir = $this->requireLogin()) return $redir;
        $this->ensureAllowed($table);

        $meta = $this->buildFieldMeta($table);
        $pk = $meta['pk'];

        $rows = DB::table($table)->orderByDesc($pk)->paginate(10);

        return view('master.index', [
            'table' => $table,
            'meta'  => $meta,
            'pk'    => $pk,
            'rows'  => $rows,
            'user'  => $this->currentUser(),
        ]);
    }

    public function create(string $table)
    {
        if ($redir = $this->requireLogin()) return $redir;
        $this->ensureAllowed($table);

        $meta = $this->buildFieldMeta($table);

        return view('master.form', [
            'table' => $table,
            'meta'  => $meta,
            'pk'    => $meta['pk'],
            'row'   => null,
            'mode'  => 'create',
            'user'  => $this->currentUser(),
        ]);
    }

    public function store(Request $request, string $table)
    {
        if ($redir = $this->requireLogin()) return $redir;
        $this->ensureAllowed($table);

        $meta = $this->buildFieldMeta($table);

        $rules = $this->validateByType($meta['fields']);
        // user.password boleh required saat create
        if ($table === 'user') {
            $rules['password'] = ['required', 'string'];
        }
        $request->validate($rules);

        $payload = $this->normalizePayload($request, $table, $meta, false);

        DB::table($table)->insert($payload);

        return redirect()->route('master.index', $table)->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit(string $table, string $id)
    {
        if ($redir = $this->requireLogin()) return $redir;
        $this->ensureAllowed($table);

        $meta = $this->buildFieldMeta($table);
        $pk = $meta['pk'];

        $row = DB::table($table)->where($pk, $id)->first();
        if (!$row) abort(404, 'Data tidak ditemukan.');

        return view('master.form', [
            'table' => $table,
            'meta'  => $meta,
            'pk'    => $pk,
            'row'   => $row,
            'mode'  => 'edit',
            'user'  => $this->currentUser(),
        ]);
    }

    public function update(Request $request, string $table, string $id)
    {
        if ($redir = $this->requireLogin()) return $redir;
        $this->ensureAllowed($table);

        $meta = $this->buildFieldMeta($table);
        $pk = $meta['pk'];

        $row = DB::table($table)->where($pk, $id)->first();
        if (!$row) abort(404, 'Data tidak ditemukan.');

        $rules = $this->validateByType($meta['fields']);
        // user.password optional saat edit
        if ($table === 'user') {
            $rules['password'] = ['nullable', 'string'];
        }
        $request->validate($rules);

        $payload = $this->normalizePayload($request, $table, $meta, true);

        DB::table($table)->where($pk, $id)->update($payload);

        return redirect()->route('master.index', $table)->with('success', 'Data berhasil diupdate.');
    }

    public function destroy(string $table, string $id)
    {
        if ($redir = $this->requireLogin()) return $redir;
        $this->ensureAllowed($table);

        $meta = $this->buildFieldMeta($table);
        $pk = $meta['pk'];

        DB::table($table)->where($pk, $id)->delete();

        return back()->with('success', 'Data berhasil dihapus.');
    }

    
}
