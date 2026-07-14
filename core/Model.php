<?php
namespace Core;

abstract class Model
{
    protected $db;
    protected $table;
    protected $primaryKey = 'id';
    protected $fillable = [];
    protected $timestamps = true;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function all($columns = ['*'])
    {
        $columnsStr = implode(', ', $columns);
        $stmt = $this->db->query("SELECT {$columnsStr} FROM {$this->table}");
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function find($id, $columns = ['*'])
    {
        $columnsStr = implode(', ', $columns);
        $stmt = $this->db->prepare("SELECT {$columnsStr} FROM {$this->table} WHERE {$this->primaryKey} = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function where($conditions, $params = [])
    {
        $where = [];
        $values = [];
        foreach ($conditions as $key => $value) {
            $where[] = "{$key} = ?";
            $values[] = $value;
        }
        $whereStr = implode(' AND ', $where);
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE {$whereStr}");
        // Bind nilai dari $conditions itu sendiri — sebelumnya kode ini
        // malah execute($params) yang selalu kosong ([]) karena tidak ada
        // pemanggil di project ini yang mengisi argumen ke-2, sehingga
        // jumlah placeholder "?" tidak pernah cocok dengan value yang di-bind
        // (SQLSTATE[HY093]: Invalid parameter number).
        $stmt->execute($values);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $fields = array_intersect_key($data, array_flip($this->fillable));
        $fields = array_filter($fields, function ($value) {
            return $value !== null;
        });

        if ($this->timestamps) {
            $fields['created_at'] = date('Y-m-d H:i:s');
            $fields['updated_at'] = date('Y-m-d H:i:s');
        }

        $columns = implode(', ', array_keys($fields));
        $placeholders = ':' . implode(', :', array_keys($fields));

        $stmt = $this->db->prepare("INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})");
        $stmt->execute($fields);
        return $this->db->lastInsertId();
    }

    public function update($id, $data)
    {
        $fields = array_intersect_key($data, array_flip($this->fillable));
        $fields = array_filter($fields, function ($value) {
            return $value !== null;
        });

        if ($this->timestamps) {
            $fields['updated_at'] = date('Y-m-d H:i:s');
        }

        $sets = [];
        foreach ($fields as $key => $value) {
            $sets[] = "{$key} = :{$key}";
        }
        $setsStr = implode(', ', $sets);
        $fields['id'] = $id;

        $stmt = $this->db->prepare("UPDATE {$this->table} SET {$setsStr} WHERE {$this->primaryKey} = :id");
        return $stmt->execute($fields);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?");
        return $stmt->execute([$id]);
    }

    public function paginate($page = 1, $perPage = 20, $conditions = '', $params = [])
    {
        $offset = ($page - 1) * $perPage;
        $countStmt = $this->db->prepare("SELECT COUNT(*) as total FROM {$this->table} {$conditions}");
        $countStmt->execute($params);
        $total = $countStmt->fetch(\PDO::FETCH_ASSOC)['total'];

        $stmt = $this->db->prepare("SELECT * FROM {$this->table} {$conditions} LIMIT ? OFFSET ?");
        $stmt->bindValue(1, $perPage, \PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, \PDO::PARAM_INT);
        $stmt->execute();
        $data = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        return [
            'data' => $data,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => ceil($total / $perPage)
        ];
    }
}