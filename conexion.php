<?php


class Conectar {
   
    protected $conexion_bd;
    private $host = ("DB_HOST"); 
    private $db = ("DB_NAME");
    private $usuario =("DB_USER") ;
    private $password = ("DB_PASS");

    /**
     * Establece la conexión con la base de datos.
     * @return PDO
     */
    protected function conectar_bd() {
        try {
            
            $this->conexion_bd = new PDO(
                "mysql:host={$this->host};dbname={$this->db};charset=utf8",
                $this->usuario,
                $this->password,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
            return $this->conexion_bd;
        } catch (PDOException $e) {
        
            echo json_encode([
                "error" => "Error al conectar con la base de datos",
                "detalle" => $e->getMessage()
            ]);
            exit;
        }
    }

  
    public function establecer_codificacion() {
        if ($this->conexion_bd) {
            $this->conexion_bd->exec("SET NAMES 'utf8'");
        }
    }
}
?>
