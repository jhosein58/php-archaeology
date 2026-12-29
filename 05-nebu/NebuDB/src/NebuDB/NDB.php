<?php

namespace NebuDB;
use NebuDB\Builders\TableBuilder;

class NDB
{
    private static ?NDB $instance = null;
    public string $path = '';
    public $db;
    const sign = 36963;
    private int $headerSize = 0;
    private array $dataTypes = [
        'int' => 'L',
        'string' => 'a'
    ];

    public static function connection(string $db): NDB
    {
        if (is_null(self::$instance)) {
            self::$instance = new self($db);
        }
        return self::$instance;
    }

    public function __construct($db)
    {
        $this->path = $db;
        $this->openFile();
        $this->initializeMetadata();
    }

    private function openFile(): void
    {
        if (!file_exists($this->path)) {
            $this->db = fopen($this->path, "wb+");
        } else {
            $this->db = fopen($this->path, "rb+");
        }
    }

    private function goTo($pos): void
    {
        fseek($this->db, $pos);
    }

    private function currentLocation()
    {
        return ftell($this->db);
    }

    private function fileSize()
    {
        return filesize($this->path);
    }

    private function goToEnd()
    {
        fseek($this->db, 0, SEEK_END);
    }

    private function read($mode, ?int $length = null)
    {
        $read = fread($this->db, $length);
        if (!$read) {
            return null;
        } else {
            return unpack($mode, $read)[1];
        }
    }

    private function readInt()
    {
        return $this->read('L', 4);
    }

    private function readOnlyString(int $len)
    {
        return $this->read('a' . $len, $len);
    }

    private function readString()
    {
        $len = $this->readInt();
        return $this->readOnlyString($len);
    }

    private function write(string $mode, $data): void
    {
        fwrite($this->db, pack($mode, $data));
    }

    private function writeInt(int $data): void
    {
        $this->write('L', $data);
    }

    private function writeOnlyString(string $data): void
    {
        $this->write('a' . strlen($data), $data);
    }

    private function writeString(string $data)
    {
        $this->writeInt(strlen($data));
        $this->writeOnlyString($data);
    }

    private function getSign(): int
    {
        return self::sign;
    }

    private function writeSign(): void
    {
        $this->goTo(0);
        $this->writeInt($this->getSign());
    }

    private function hasSign(): bool
    {
        $this->goTo(0);
        return $this->readInt() === $this->getSign();
    }

    public function getHeaders(): ?array
    {
        $headers = null;
        if ($this->hasSign()) {

            $this->goTo(0);

            $headers = [];

            $headers['sign'] = $this->readInt();
            $headers['tableCount'] = $this->readInt();
            $headers['recordsCount'] = $this->readInt();
            $headers['lastTable'] = $this->readInt();

        }
        return $headers;
    }

    private function updateHeaders($header, $value): void
    {
        if ($this->hasSign()) {
            switch ($header) {
                case 'tableCount':
                    $this->goTo(4);
                    break;
                case 'recordsCount':
                    $this->goTo(8);
                    break;
                case 'lastTable':
                    $this->goTo(12);
                    break;
            }
            $this->writeInt($value);
        }
    }

    private function metaDataBuilder(array $data)
    {
        $this->goToEnd();
        foreach ($data as $segment) {
            switch ($segment['type']) {
                case 'int':
                    $this->writeInt($segment['value']);
                    break;
                case 'string':
                    $this->writeString($segment['value']);
                    break;
            }
        }
    }

    private function initializeMetadata()
    {
        if (!$this->hasSign()) {

            $this->writeSign();
            $this->metaDataBuilder([
                ['type' => 'int', 'value' => 0],
                ['type' => 'int', 'value' => 0],
                ['type' => 'int', 'value' => 0],
            ]);

        }
    }

    private function addTable(string $tableName, $fields)
    {
        if ($this->issetTable($tableName)) {
            return;
        }
        $this->goToEnd();
        $pos = $this->currentLocation();
        $tblFields = [];
        $fieldsCount = count($fields);
        foreach ($fields as $name => $fieldType) {
            $type = 0;
            switch ($fieldType) {
                case 'int':
                    $type = 1;
                    break;
                case 'string':
                    $type = 2;
                    break;
            }
            $tblFields[] = ['type' => 'int', 'value' => $type];
            $tblFields[] = ['type' => 'string', 'value' => $name];
        }
        $this->metaDataBuilder([
            ['type' => 'string', 'value' => $tableName],
            ['type' => 'int', 'value' => 0],
            ['type' => 'int', 'value' => 0],
            ['type' => 'int', 'value' => 0],
            ['type' => 'int', 'value' => $fieldsCount],
            ...$tblFields,
        ]);
        $lastTable = $this->getHeaders()['lastTable'];
        if ($lastTable !== 0) {
            $this->updateTableByPos($lastTable, 'nextTable', $pos);
        }
        $this->updateHeaders('tableCount', $this->getHeaders()['tableCount'] + 1);
        $this->updateHeaders('lastTable', $pos);
    }

    private function getTableByPos(int $pos)
    {
        $this->goTo($pos);
        $tblFields = [];
        $positions = [];

        $tblFields['name'] = $this->readString();

        $positions['firstRecord'] = $this->currentLocation();
        $tblFields['firstRecord'] = $this->readInt();

        $positions['lastRecord'] = $this->currentLocation();
        $tblFields['lastRecord'] = $this->readInt();

        $positions['nextTable'] = $this->currentLocation();
        $tblFields['nextTable'] = $this->readInt();

        $positions['fieldsCount'] = $this->currentLocation();
        $tblFields['fieldsCount'] = $this->readInt();

        $tblFields['pos'] = $positions;

        $fields = [];
        for ($i = 0; $i < $tblFields['fieldsCount']; $i++) {
            $type = $this->readInt();
            $content = $this->readString();
            $fields[] = ['type' => $type == 1 ? 'int' : 'string', 'name' => $content];
        }
        $tblFields['fields'] = $fields;
        return $tblFields;

    }

    private function updateTableByPos(int $pos, string $metaName, int $value)
    {
        $tbl = $this->getTableByPos($pos);
        $this->goTo($tbl['pos'][$metaName]);
        $this->writeInt($value);
    }

    public function hasTable(): bool
    {
        return $this->getHeaders()['tableCount'] > 0;
    }

    public function findAllTables(?int $index = null): array
    {
        if (!$this->hasTable() or $index === 0) {
            return [];
        }
        if ($index === null) {
            $pos = 16;
        } else {
            $pos = $index;
        }
        $tbl = $this->getTableByPos($pos);
        $current = $tbl['name'];
        $next = $tbl['nextTable'];

        return [...[$current => $pos], ...$this->findAllTables($next)];
    }

    public function issetTable(string $name): bool
    {
        $tbl = $this->findAllTables();
        if (array_key_exists($name, $tbl)) {
            return true;
        }
        return false;
    }

    private function whereTable(string $name)
    {
        return $this->findAllTables()[$name] ?? null;
    }

    public function getTable(string $name): ?array
    {
        return $this->getTableByPos($this->whereTable($name)) ?? null;
    }

    public function newRecord(string $tableName, $fields)
    {
        $this->goToEnd();
        $pos = $this->currentLocation();

        $tblPos = $this->whereTable($tableName);

        $this->metaDataBuilder([
            ['type' => 'int', 'value' => $tblPos],
            ['type' => 'int', 'value' => 0],
            ...$fields
        ]);
        $tbl = $this->getTableByPos($tblPos);
        $firstRec = $tbl['firstRecord'];
        if ($firstRec === 0) {
            $this->updateTableByPos($tblPos, 'firstRecord', $pos);
        }
        if($tbl['lastRecord'] !== 0) {
            $this->updateNextRecord($tbl['lastRecord'], $pos);
        }
        $this->updateTableByPos($tblPos, 'lastRecord', $pos);
        $this->updateHeaders('recordsCount', $this->getHeaders()['recordsCount'] + 1);
    }
    public function getRecord($pos){
        $this->goTo($pos);
        $tblPos = $this->readInt();
        $tbl = $this->getTableByPos($tblPos);
        $this->goTo($pos + 4);
        $positions = [];
        $positions['nextRecord'] = $this->currentLocation();
        $nextRec = $this->readInt();


        $items = [];
        $items['nextRecord'] = $nextRec;

        foreach ($tbl['fields'] as $field) {
            $data = null;
            $positions[$field['name']] = $this->currentLocation();
            switch ($field['type']) {
                case 'int':
                    $data = $this->readInt();
                    break;
                case 'string':

                    $data = $this->readString();
                    break;
            }
            $items['fields'][$field['name']] = $data;
        }
        $items['pos'] = $positions;
        return $items;
    }
    private function updateNextRecord(string $pos, $value)
    {
        $record = $this->getRecord($pos);
        $this->goTo($record['pos']['nextRecord']);
        $this->writeInt($value);
    }
    public function fetchAll(?string $tableName, ?int $index = null){
        if($index === 0){
            return [];
        }
        $pos = $index;
        if ($index === null) {
            $tbl = $this->getTable($tableName);
            $pos = $tbl['firstRecord'];
        }
        $rec = $this->getRecord($pos);
        $fields = $rec['fields'];
        $nextRec = $rec['nextRecord'];

        return [$fields, ...$this->fetchAll(null, $nextRec)];
    }
    private function generateTableBuilder(): TableBuilder
    {
        return  new TableBuilder;
    }
    public function table(string $name, callable $callback): void
    {
        $tbl = $this->generateTableBuilder();
        $callback($tbl);
        $this->addTable($name, $tbl->getColumns());
    }


}