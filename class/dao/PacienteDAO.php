<?php
// class/dao/PacienteDAO.php
require_once __DIR__ . '/../../db/class.DataBase.php';
require_once __DIR__ . '/../class.Paciente.php';

class PacienteDAO {
    private $db;
    private $table = 'pacientes';

    public function __construct(DataBase $db) {
        $this->db = $db;
    }

    public function insert(Paciente $p): int {
        $sql = "INSERT INTO pacientes
            (nombre, apellidos, dni, fecha_nacimiento, email, foto, delegacion_id)
            VALUES
            (:nombre, :apellidos, :dni, :fecha_nacimiento, :email, :foto, :delegacion_id)";
        $params = [
            ':nombre' => $p->getNombre(),
            ':apellidos' => $p->getApellidos(),
            ':dni' => $p->getDni(),
            ':fecha_nacimiento' => $p->getFechaNacimiento(),
            ':email' => $p->getEmail(),
            ':foto' => $p->getFoto(),
            ':delegacion_id' => $p->getDelegacionId(),
        ];
        $this->db->ejecutarNonQuery($sql, $params);
        return (int)$this->db->lastInsertId();
    }

    public function update(Paciente $p): bool {
        if (!$p->getId()) throw new InvalidFieldException("ID requerido para actualizar");
        $sql = "UPDATE {$this->table}
            SET
            nombre=:nombre,
            apellidos=:apellidos,
            dni=:dni,
            fecha_nacimiento=:fecha_nacimiento,
            email=:email,
            foto=:foto,
            delegacion_id=:delegacion_id
            WHERE id=:id";
        $params = [
            ':nombre' => $p->getNombre(),
            ':apellidos' => $p->getApellidos(),
            ':dni' => $p->getDni(),
            ':fecha_nacimiento' => $p->getFechaNacimiento(),
            ':email' => $p->getEmail(),
            ':foto' => $p->getFoto(),
            ':delegacion_id' => $p->getDelegacionId(),
            ':id' => $p->getId()
        ];
        $cnt = $this->db->ejecutarNonQuery($sql, $params);
        return $cnt > 0;
    }

    public function delete(int $id): bool {
        $sql = "DELETE FROM {$this->table} WHERE id=:id";
        $cnt = $this->db->ejecutarNonQuery($sql, [':id'=>$id]);
        return $cnt > 0;
    }

    public function findById(int $id): ?Paciente {
        $rows = $this->db->ejecutarConsulta("SELECT * FROM {$this->table} WHERE id=:id", [':id'=>$id]);
        if (count($rows) === 0) return null;
        return Paciente::fromArray($rows[0]);
    }

    public function findAll(): array {
        $rows = $this->db->ejecutarConsulta("SELECT * FROM {$this->table} ORDER BY id DESC");
        $res = [];
        foreach ($rows as $r) $res[] = Paciente::fromArray($r);
        return $res;
    }
public function buscar($texto){

    $sql = "
        SELECT * FROM pacientes
        WHERE nombre LIKE :nombre
        OR dni LIKE :dni
    ";

    $rows = $this->db->ejecutarConsulta($sql, [
        ':nombre' => "%$texto%",
        ':dni' => "%$texto%"
    ]);

    $res = [];

    foreach($rows as $r){

        $res[] = Paciente::fromArray($r);

    }

    return $res;
}}