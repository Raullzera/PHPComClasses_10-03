<?php
    class Usuario{
        private $id;
        private $email;
        private $nome;
        private $senha;
        private $pdo;    

        public function conecta(){
            $dns = "mysql:dbname=etimUsuario;host=localhost";
            $userName = "root";
            $userPass = "";

            try {
                $this->pdo = new PDO($dns, $userName, $userPass);
                return true;
            } catch (\Throwable $th){
                return false;   
            }
        }

        public function inserirUsuario($nome, $email, $senha){
            // variavel com consulta SQL
            $sql = "INSERT INTO usuario SET nome = :n, email = :e, senha = :s";

            // passar consulta 67 para o prepare pdo
            $stmt = $this->pdo->prepare($sql);

            // cada apelido, criar bindvalue
            $stmt->bindValue(":e", $email);
            $stmt->bindValue(":n", $nome);
            $stmt->bindValue(":s", $senha);

            // exec comando e retornar verdadeiro ou ou falso

            return $stmt->execute();
        }

    }