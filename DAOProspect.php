<?php
require_once(DS . BASE_DIR . '/configdb.php');
require_once('Prospect.php');

class DAOProspect {

    private function conectarBanco() {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            throw new Exception("Erro na conexão com o banco: " . $conn->connect_error);
        }
        return $conn;
    }

    public function incluirProspect($nome, $email, $celular, $facebook, $whatsapp) {
        $conn = $this->conectarBanco();
        $sql = "INSERT INTO prospect (nome, email, celular, facebook, whatsapp) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Erro na preparação da query: " . $conn->error);
        }
        $stmt->bind_param("sssss", $nome, $email, $celular, $facebook, $whatsapp);
        if (!$stmt->execute()) {
            throw new Exception("Erro ao inserir prospect: " . $stmt->error);
        }
        $stmt->close();
        $conn->close();
        return true;
    }

    public function atualizarProspect($nome, $email, $celular, $facebook, $whatsapp, $codProspect) {
        $conn = $this->conectarBanco();
        $sql = "UPDATE prospect SET nome = ?, email = ?, celular = ?, facebook = ?, whatsapp = ? WHERE cod_prospect = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Erro na preparação da query: " . $conn->error);
        }
        $stmt->bind_param("sssssi", $nome, $email, $celular, $facebook, $whatsapp, $codProspect);
        if (!$stmt->execute()) {
            throw new Exception("Erro ao atualizar prospect: " . $stmt->error);
        }
        $stmt->close();
        $conn->close();
        return true;
    }

    public function excluirProspect($codProspect) {
        $conn = $this->conectarBanco();
        $sql = "DELETE FROM prospect WHERE cod_prospect = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Erro na preparação da query: " . $conn->error);
        }
        $stmt->bind_param("i", $codProspect);
        if (!$stmt->execute()) {
            throw new Exception("Erro ao excluir prospect: " . $stmt->error);
        }
        $stmt->close();
        $conn->close();
        return true;
    }

    public function buscarProspects($email = null) {
        $conn = $this->conectarBanco();
        $prospects = [];
        if ($email) {
            $sql = "SELECT * FROM prospect WHERE email = ?";
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                throw new Exception("Erro na preparação da query: " . $conn->error);
            }
            $stmt->bind_param("s", $email);
        } else {
            $sql = "SELECT * FROM prospect";
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                throw new Exception("Erro na preparação da query: " . $conn->error);
            }
        }

        if (!$stmt->execute()) {
            throw new Exception("Erro ao buscar prospects: " . $stmt->error);
        }

        $resultado = $stmt->get_result();
        while ($row = $resultado->fetch_assoc()) {
            $prospect = new Prospect(
                $row['cod_prospect'],
                $row['nome'],
                $row['email'],
                $row['celular'],
                $row['facebook'],
                $row['whatsapp']
            );
            $prospects[] = $prospect;
        }

        $stmt->close();
        $conn->close();
        return $prospects;
    }
}
?>