<?php
// class/class.Paciente.php
require_once __DIR__ . '/abstract.class.Entidad.php';
require_once __DIR__ . '/class.DataExceptions.php';
require_once __DIR__ . '/function.globales.php';

class Paciente extends Entidad {
    private $id;
    private $nombre;
    private $apellidos;
    private $foto;
    private $dni;
    private $fecha_nacimiento;
    private $email;
    private $delegacion_id;

    public function __construct(string $nombre = '', string $apellidos = '', string $dni = '', ?string $fecha_nacimiento = null, string $email = '', ?int $delegacion_id = null) {
        if ($nombre) $this->setNombre($nombre);
        if ($apellidos) $this->setApellidos($apellidos);
        if ($dni) $this->setDni($dni);
        if ($fecha_nacimiento) $this->setFechaNacimiento($fecha_nacimiento);
        if ($email) $this->setEmail($email);
        if ($delegacion_id !== null) $this->setDelegacionId($delegacion_id);
    }

    public function getId(): ?int { return $this->id ?? null; }
    public function setId(int $id): void { $this->id = $id; }

    public function getNombre(): string { return $this->nombre; }
    public function setNombre(string $n): void {
        $n = trim($n);
        if ($n === '') throw new InvalidFieldException("Nombre vacío");
        if (strlen($n) > 100) throw new InvalidFieldException("Nombre demasiado largo");
        $this->nombre = $n;
    }
    public function getFoto() {
    return $this->foto;
}

public function setFoto($foto) {
    $this->foto = $foto;
}
    public function getApellidos(): string { return $this->apellidos; }
    public function setApellidos(string $a): void {
        $this->apellidos = trim($a);
    }

    public function getDni(): string { return $this->dni; }
    public function setDni(string $d): void {

    $d = strtoupper(trim($d));

    if($d == ''){
        throw new InvalidDniException("DNI vacío");
    }

    $this->dni = $d;
}

    public function getFechaNacimiento(): ?string { return $this->fecha_nacimiento ?? null; }
    public function setFechaNacimiento(string $f): void {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $f)) throw new InvalidFieldException("Formato fecha inválido, usar YYYY-MM-DD");
        $this->fecha_nacimiento = $f;
    }

    public function getEmail(): string { return $this->email; }
    public function setEmail(string $e): void {
        if ($e !== '' && !filter_var($e, FILTER_VALIDATE_EMAIL)) throw new InvalidFieldException("Email inválido");
        $this->email = $e;
    }

    public function getDelegacionId(): ?int { return $this->delegacion_id ?? null; }
    public function setDelegacionId(?int $id): void { $this->delegacion_id = $id !== null ? (int)$id : null; }

    public function toArray(): array {
        return [
            'id' => $this->getId(),
            'nombre' => $this->getNombre(),
            'apellidos' => $this->getApellidos(),
            'dni' => $this->getDni(),
            'fecha_nacimiento' => $this->getFechaNacimiento(),
            'email' => $this->getEmail(),
            'foto' => $this->getFoto(),
            'delegacion_id' => $this->getDelegacionId()
        ];
    }

    public static function fromArray(array $data): self {
        $p = new self();
        if (!empty($data['id'])) $p->setId((int)$data['id']);
        if (isset($data['nombre'])) $p->setNombre($data['nombre']);
        if (isset($data['apellidos'])) $p->setApellidos($data['apellidos']);
        if (!empty($data['dni'])) $p->setDni($data['dni']);
        if (!empty($data['fecha_nacimiento'])) $p->setFechaNacimiento($data['fecha_nacimiento']);
        if (isset($data['email'])) $p->setEmail($data['email']);
        if (isset($data['foto'])) $p->setFoto($data['foto']);
        if (isset($data['delegacion_id'])) $p->setDelegacionId($data['delegacion_id']);
return $p;}
public static function getNombreTabla(): string {
return 'pacientes';
        }
    }

