<?php
class Persona {
private $dni, $apellidos, $nombre, $sexo, $nacionalidad, $nacimiento, $emision, $validez, $numSoporte;

public function __construct($dni, $apellidos, $nombre, $sexo, $nacionalidad, $nacimiento, $emision, $validez, $numSoporte) {
$this->dni = $dni; $this->apellidos = $apellidos; $this->nombre = $nombre;
$this->sexo = $sexo; $this->nacionalidad = $nacionalidad; $this->nacimiento = $nacimiento;
$this->emision = $emision; $this->validez = $validez; $this->numSoporte = $numSoporte;
}

public function getDni() { return $this->dni; }
public function setDni($dni) { $this->dni = $dni; }

public function getApellidos() { return $this->apellidos; }
public function setApellidos($apellidos) { $this->apellidos = $apellidos; }

public function getNombre() { return $this->nombre; }
public function setNombre($nombre) { $this->nombre = $nombre; }

public function getSexo() { return $this->sexo; }
public function setSexo($sexo) { $this->sexo = $sexo; }

public function getNacionalidad() { return $this->nacionalidad; }
public function setNacionalidad($nacionalidad) { $this->nacionalidad = $nacionalidad; }

public function getNacimiento() { return $this->nacimiento; }
public function setNacimiento($nacimiento) { $this->nacimiento = $nacimiento; }

public function getEmision() { return $this->emision; }
public function setEmision($emision) { $this->emision = $emision; }

public function getValidez() { return $this->validez; }
public function setValidez($validez) { $this->validez = $validez; }

public function getNumSoporte() { return $this->numSoporte; }
public function setNumSoporte($numSoporte) { $this->numSoporte = $numSoporte; }

public function __destruct() {
echo "
Objeto destruido.";
}
}

$p = new Persona("99999999R", "ESPAÑOLA ESPAÑOLA", "CARMEN", "F", "ESP", "01 01 1980", "02 06 2021", "02 06 2031", "CAA000000");
$p->setNombre("LAURA");
echo $p->getNombre() . " - " . $p->getDni();
?>