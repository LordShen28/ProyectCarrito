<?php
class Usuario {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function buscarPorEmail($email) {
        $email = mysqli_real_escape_string($this->conexion, $email);
        $query = "SELECT * FROM usuarios WHERE email = '$email'";
        $resultado = mysqli_query($this->conexion, $query);
        
        if ($resultado && mysqli_num_rows($resultado) > 0) {
            return mysqli_fetch_assoc($resultado);
        }
        return false;
    }

    public function registrar($nombre, $email, $password) {
        $nombre = mysqli_real_escape_string($this->conexion, $nombre);
        $email = mysqli_real_escape_string($this->conexion, $email);
        $password_encriptada = password_hash($password, PASSWORD_BCRYPT);

        $query = "INSERT INTO usuarios (nombre, email, password) VALUES ('$nombre', '$email', '$password_encriptada')";
        return mysqli_query($this->conexion, $query);
    }
}
?>
