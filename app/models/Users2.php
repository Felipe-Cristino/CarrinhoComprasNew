<?php

namespace Models;

use Models\BaseModel;

class Users2 extends BaseModel
{
    public function get_user_full_data($id)
    {
        // get all necessary user data to insert in the session
        $params = [
            ':id' => $id
        ];

        $this->db_connect();
        $results = $this->query(
            "SELECT " .
                "usuarios.profile, " .
                "usuarios_kit.name, " .
                "usuarios_kit.gender, " .
                "usuarios_kit.birthdate, " .
                "usuarios_kit.phone, " .
                "usuarios_kit.estado, " .
                "usuarios_kit.cidade " .
                "FROM usuarios " .
                "LEFT JOIN usuarios_kit " .
                "ON usuarios.id = usuarios_kit.id_usuario " .
                "WHERE usuarios.id = :id",
            $params
        );
        
        return [
            'status' => 'success',
            'data' => $results->results[0]
        ];
    }

    public function check_if_user_exists($id, $email)
    {
        // check if there is already a client with the same name
        $params = [
            ':id' => $id,
            ':client_email' => $email
        ];

        $this->db_connect();
        $results = $this->query(
            "SELECT id from usuarios " .
                "WHERE AES_ENCRYPT(:client_email, '" . MYSQL_AES_KEY . "') = email " .
                "AND id <> :id",
            $params
        );

        if ($results->affected_rows == 0) {
            return [
                'status' => false
            ];
        } else {
            return [
                'status' => true
            ];
        }
    }

    // =======================================================
    public function update_user_data($id, $post_data)
    {
        // updates the agent's client data in the database
        $birthdate = new \DateTime($post_data['text_birthdate']);
        $params = [
            ':id' => $id,
            ':name' => $post_data['text_name'],
            ':gender' => $post_data['radio_gender'],
            ':birthdate' => $birthdate->format('Y-m-d H:i:s'),
            ':phone' => $post_data['text_phone'],
            ':estado' => $post_data['select_estado'],
            ':cidade' => $post_data['text_cidade'],
            ':profile' => $post_data['select_profile']
        ];
        $this->db_connect();
        $this->non_query(
            "UPDATE usuarios_kit uk " . 
                "LEFT JOIN usuarios u ON uk.id_usuario = u.id " .
                "SET uk.name = :name, " .
                "uk.gender = :gender, " .
                "uk.birthdate = :birthdate, " .
                "uk.phone = :phone, " .
                "uk.estado = :estado, " .
                "uk.cidade = :cidade, " .
                "u.profile = :profile, " .
                "uk.uk_updated_at = NOW(), " .
                "u.u_updated_at = NOW() " .
                "WHERE uk.id_usuario = :id",
            $params
        );

    }

    public function get_all_produtos($cat, $es, $ci, $preco)
    {

        if (empty($es) && empty($ci)) {
            $params = [
                ':cat' => $cat
            ];
        } else if (!empty($es) && empty($ci)) {
            $params = [
                ':cat' => $cat,
                ':es' => $es
            ];
        } else if (!empty($es) && !empty($ci)) {
            $params = [
                ':cat' => $cat,
                ':es' => $es,
                ':ci' => $ci
            ];
        }

        $this->db_connect();
        $results = $this->query(
            "SELECT produtos.id, produtos.nome_produto, produtos.preco, " .
                "produtos.categoria, produtos.endereco_imagem, " .
                "usuarios_kit.estado, usuarios_kit.cidade " .
                "FROM produtos LEFT JOIN usuarios_kit " .
                "ON produtos.id_vendedor = usuarios_kit.id_usuario " .
                "WHERE produtos.categoria = :cat " .
                (!empty($es) ? "AND usuarios_kit.estado = :es " : "") .
                (!empty($ci) ? "AND usuarios_kit.cidade = :ci " : "") .
                "AND produtos.p_deleted_at IS NULL " .
                (!empty($preco) ? "ORDER BY produtos.preco $preco " : "") .
                "LIMIT 100",
            $params
        );

        return $results;
    }

    public function get_all_produtos_Form($busca, $es, $ci, $preco)
    {
        $params = [];

        if (!empty($es) && empty($ci)) {
            $params = [
                ':es' => $es
            ];
        } else if (!empty($es) && !empty($ci)) {
            $params = [
                ':es' => $es,
                ':ci' => $ci
            ];
        }

        $this->db_connect();
        $results = $this->query(
            "SELECT produtos.id, produtos.nome_produto, produtos.preco, " .
                "produtos.categoria, produtos.endereco_imagem, " .
                "usuarios_kit.estado, usuarios_kit.cidade " .
                "FROM produtos LEFT JOIN usuarios_kit " .
                "ON produtos.id_vendedor = usuarios_kit.id_usuario " .
                "WHERE produtos.nome_produto LIKE '%$busca%' " .
                (!empty($es) ? "AND usuarios_kit.estado = :es " : "") .
                (!empty($ci) ? "AND usuarios_kit.cidade = :ci " : "") .
                "AND produtos.p_deleted_at IS NULL " .
                (!empty($preco) ? "ORDER BY produtos.preco $preco " : "") .
                "LIMIT 100",
            $params
        );

        return $results;
    }

    public function getTodosEstados($cat) {

        $params = [
            ':cat' => $cat
        ];

        $this->db_connect();
        $results = $this->query(
            "(SELECT e.sigla_estado, e.nome_estado, " .
            "COUNT(*) AS results FROM produtos p " .
            "LEFT JOIN usuarios_kit uk " .
            "ON p.id_vendedor = uk.id_usuario LEFT JOIN estados e " .
            "ON uk.estado = e.sigla_estado " . 
            "WHERE p.categoria = :cat " .
            "GROUP BY e.sigla_estado, e.nome_estado) " .
            "UNION " . 
            "(SELECT sigla_estado, nome_estado, NULL FROM estados " .
            "WHERE sigla_estado NOT IN " .

            "(SELECT e.sigla_estado FROM produtos p " .
            "LEFT JOIN usuarios_kit uk " .
            "ON p.id_vendedor = uk.id_usuario LEFT JOIN estados e " .
            "ON uk.estado = e.sigla_estado " . 
            "WHERE p.categoria = :cat " .
            "GROUP BY e.sigla_estado, e.nome_estado) " .

            ") ",
            $params
        );
        
        return $results->results;
    }

    public function getPropriedadesDosEstados($es, $cat) {

        $params = [
            ':es' => $es,
            ':cat' => $cat
        ];

        $this->db_connect();
        $results = $this->query(
            "(SELECT e.nome_estado, e.capital, e.DDD, " .
                "COUNT(*) AS results FROM produtos p " .
                "LEFT JOIN usuarios_kit uk " .
                "ON p.id_vendedor = uk.id_usuario " .
                "LEFT JOIN estados e ON estado = e.sigla_estado " .
                "WHERE e.sigla_estado = :es " .
                "AND p.categoria = :cat " .
                "AND uk.cidade = e.capital " .
                "GROUP BY e.nome_estado, e.capital, e.DDD) " .
            "UNION " .
            "(SELECT nome_estado, capital, DDD, " .
                "NULL FROM estados WHERE estados.sigla_estado = :es " .
                "AND nome_estado NOT IN " .

                "(SELECT e.nome_estado FROM produtos p " .
                "LEFT JOIN usuarios_kit uk " .
                "ON p.id_vendedor = uk.id_usuario " .
                "LEFT JOIN estados e ON estado = e.sigla_estado " .
                "WHERE e.sigla_estado = :es " .
                "AND p.categoria = :cat " .
                "AND uk.cidade = e.capital " .
                "GROUP BY e.nome_estado, e.capital, e.DDD) " .

                ")",
                $params
            
        );
        
        return $results->results[0];

    }

    public function getCidadesDosEstados($es, $cat) {

        $params = [
            ':es' => $es,
            ':cat' => $cat
        ];

        $this->db_connect();
        $results = $this->query(
            "(SELECT c.nome_cidade, COUNT(*) AS results " .
                "FROM produtos p LEFT JOIN usuarios_kit uk " .
                "ON p.id_vendedor = uk.id_usuario " .
                "LEFT JOIN cidades c ON uk.cidade = c.nome_cidade " .
                "LEFT JOIN estados e  ON c.id_estado = e.id " .
                "WHERE e.sigla_estado = :es " .
                "AND p.categoria = :cat " .
                "AND c.nome_cidade <> e.capital " .
                "GROUP BY c.nome_cidade) " .
                "UNION " .
                "(SELECT c.nome_cidade, NULL FROM cidades c " .
                "LEFT JOIN estados e ON c.id_estado = e.id " .
                "WHERE e.sigla_estado = :es " .
                "AND c.nome_cidade <> e.capital " .
                "AND c.nome_cidade NOT IN " .

                "(SELECT c.nome_cidade " .
                "FROM produtos p LEFT JOIN usuarios_kit uk " .
                "ON p.id_vendedor = uk.id_usuario " .
                "LEFT JOIN cidades c ON uk.cidade = c.nome_cidade " .
                "LEFT JOIN estados e  ON c.id_estado = e.id " .
                "WHERE e.sigla_estado = :es " .
                "AND p.categoria = :cat " .
                "AND c.nome_cidade <> e.capital " .
                "GROUP BY c.nome_cidade) " .

                "GROUP BY c.nome_cidade)",
            $params
        );
        
        return $results->results;
    }

//===================BUSCA==================

    public function getTodosEstados2($busca) {

        $this->db_connect();
        $results = $this->query(
            "(SELECT e.sigla_estado, e.nome_estado, " .
            "COUNT(*) AS results FROM produtos p " .
            "LEFT JOIN usuarios_kit uk " .
            "ON p.id_vendedor = uk.id_usuario LEFT JOIN estados e " .
            "ON uk.estado = e.sigla_estado " . 
            "WHERE p.nome_produto LIKE '%$busca%' " .
            "GROUP BY e.sigla_estado, e.nome_estado) " .
            "UNION " . 
            "(SELECT sigla_estado, nome_estado, NULL FROM estados " .
            "WHERE sigla_estado NOT IN " .

            "(SELECT e.sigla_estado FROM produtos p " .
            "LEFT JOIN usuarios_kit uk " .
            "ON p.id_vendedor = uk.id_usuario LEFT JOIN estados e " .
            "ON uk.estado = e.sigla_estado " . 
            "WHERE p.nome_produto LIKE '%$busca%' " .
            "GROUP BY e.sigla_estado, e.nome_estado) " .

            ") "
        );
        
        return $results->results;
    }

    public function getPropriedadesDosEstados2($es, $busca) {

        $params = [
            ':es' => $es
        ];

        $this->db_connect();
        $results = $this->query(
            "(SELECT e.nome_estado, e.capital, e.DDD, " .
                "COUNT(*) AS results FROM produtos p " .
                "LEFT JOIN usuarios_kit uk " .
                "ON p.id_vendedor = uk.id_usuario " .
                "LEFT JOIN estados e ON estado = e.sigla_estado " .
                "WHERE e.sigla_estado = :es " .
                "AND p.nome_produto LIKE '%$busca%' " .
                "AND uk.cidade = e.capital " .
                "GROUP BY e.nome_estado, e.capital, e.DDD) " .
            "UNION " .
            "(SELECT nome_estado, capital, DDD, " .
                "NULL FROM estados WHERE estados.sigla_estado = :es " .
                "AND nome_estado NOT IN " .

                "(SELECT e.nome_estado FROM produtos p " .
                "LEFT JOIN usuarios_kit uk " .
                "ON p.id_vendedor = uk.id_usuario " .
                "LEFT JOIN estados e ON estado = e.sigla_estado " .
                "WHERE e.sigla_estado = :es " .
                "AND p.nome_produto LIKE '%$busca%' " .
                "AND uk.cidade = e.capital " .
                "GROUP BY e.nome_estado, e.capital, e.DDD) " .

                ")",
                $params
            
        );
        
        return $results->results[0];
    }

    public function getCidadesDosEstados2($es, $busca) {

        $params = [
            ':es' => $es
        ];

        $this->db_connect();
        $results = $this->query(
            "(SELECT c.nome_cidade, COUNT(*) AS results " .
                "FROM produtos p LEFT JOIN usuarios_kit uk " .
                "ON p.id_vendedor = uk.id_usuario " .
                "LEFT JOIN cidades c ON uk.cidade = c.nome_cidade " .
                "LEFT JOIN estados e  ON c.id_estado = e.id " .
                "WHERE e.sigla_estado = :es " .
                "AND p.nome_produto LIKE '%$busca%' " .
                "AND c.nome_cidade <> e.capital " .
                "GROUP BY c.nome_cidade) " .
                "UNION " .
                "(SELECT c.nome_cidade, NULL FROM cidades c " .
                "LEFT JOIN estados e ON c.id_estado = e.id " .
                "WHERE e.sigla_estado = :es " .
                "AND c.nome_cidade <> e.capital " .
                "AND c.nome_cidade NOT IN " .

                "(SELECT c.nome_cidade " .
                "FROM produtos p LEFT JOIN usuarios_kit uk " .
                "ON p.id_vendedor = uk.id_usuario " .
                "LEFT JOIN cidades c ON uk.cidade = c.nome_cidade " .
                "LEFT JOIN estados e  ON c.id_estado = e.id " .
                "WHERE e.sigla_estado = :es " .
                "AND p.nome_produto LIKE '%$busca%' " .
                "AND c.nome_cidade <> e.capital " .
                "GROUP BY c.nome_cidade) " .

                "GROUP BY c.nome_cidade)",
            $params
        );
        
        return $results->results;
    }
    
    public function getCidadesDosEstadosSelect($es){

        $params = [
            ':es' => $es
        ];

        $this->db_connect();
        $results = $this->query(
            "SELECT c.nome_cidade FROM estados e " .
            "LEFT JOIN cidades c ON c.id_estado = e.id " .
            "WHERE e.sigla_estado = :es " .
            "ORDER BY c.nome_cidade ASC",
            $params
        );
        
        return $results->results;
    }

    public function getEstadosFromSelect() {

        $this->db_connect();
        $results = $this->query(
            "SELECT sigla_estado FROM estados"
        );
        
        return $results->results;
    }

    public function getTodosNomesCategoria() {
        
        $this->db_connect();
        $results = $this->query(
            "SELECT nome_categoria FROM categorias"
        );
        
        return $results->results;
    }

    public function getUmNomeCategoria($cat) {

        $params = [
            ':cat' => $cat
        ];

        $this->db_connect();
        $results = $this->query(
            "SELECT nome_categoria FROM categorias " .
            "WHERE nome_categoria = :cat",
            $params 
        );
        
        $results = $results->affected_rows !== 0 ? $results->results[0]->nome_categoria : "";
        
        return $results;
    }

    public function get_produto($id_produto)
    {

        $params = [
            ':id_produto' => $id_produto
        ];

        $this->db_connect();
        $results = $this->query(
            "SELECT p.id, p.nome_produto, p.preco, " .
                "p.quantidade_disponivel, p.complemento, " .
                "p.endereco_imagem, p.p_created_at, " .
                "uk.estado, uk.cidade, " .
                "uk.phone, uk.name, uk.uk_created_at " .
                "FROM produtos p LEFT JOIN usuarios_kit uk " .
                "ON p.id_vendedor = uk.id_usuario " .
                "WHERE p.id = :id_produto " .
                "AND p.p_deleted_at IS NULL",
            $params
        );
        
        return $results;
    }

    public function verificar_disponibilidade_produtos($id)
    {

        $params = [
            ':id_usuario' => $id
        ];
        $this->db_connect();
        $this->non_query(
            "UPDATE car_encomendas_produtos cep " .
                "LEFT JOIN produtos p ON cep.id_produto = p.id " .
                "SET cep.quantidade = p.quantidade_disponivel " .
                "WHERE cep.id_usuario = :id_usuario " .
                "AND p.p_deleted_at IS NULL " .
                "AND p.quantidade_disponivel < cep.quantidade",
            $params
        );
    }

    public function car_encomendas_produtos_show($id)
    {

        $this->db_connect();
        $results = $this->query(
            "SELECT " .
                "cep.id_produto, p.nome_produto, cep.quantidade, " .
                "p.preco, p.id_vendedor, p.endereco_imagem, uk.name " .
                "FROM car_encomendas_produtos cep LEFT JOIN produtos p " .
                "ON cep.id_produto = p.id " .
                "LEFT JOIN usuarios_kit uk ON p.id_vendedor = uk.id_usuario " .
                "WHERE cep.id_usuario = $id"
        );

        return $results;
    }

    public function car_encomendas_produtos_show_total($id)
    {

        $this->db_connect();
        $results = $this->query(
            "SELECT " .
                "SUM(CAST(cep.quantidade * p.preco AS DECIMAL(10,2))) as preco_total " .
                "FROM car_encomendas_produtos cep LEFT JOIN produtos p " .
                "ON cep.id_produto = p.id " .
                "LEFT JOIN usuarios_kit uk ON p.id_vendedor = uk.id_usuario " .
                "WHERE cep.id_usuario = $id"
        );

        return $results;
    }

    public function car_encomendas_show_propriedades_produto($id_produto)
    {

        $this->db_connect();
        $results = $this->query(
            "SELECT p.id, p.nome_produto, p.quantidade_disponivel, " .
                "p.preco, p.endereco_imagem, uk.name " .
                "FROM produtos p LEFT JOIN usuarios_kit uk " .
                "ON p.id_vendedor = uk.id_usuario " .
                "WHERE p.id = $id_produto"
        );

        return $results;
    }

    public function check_if_produto_is_disponivel($id_produto)
    {

        $params = [
            ':id_produto' => $id_produto
        ];

        $this->db_connect();
        $results = $this->query(
            "SELECT p.p_deleted_at " .
                "FROM produtos p WHERE p.id = :id_produto",
            $params
        );

        return $results;
    }

    public function add_carrinho_query($id_produto, $id_usuario)
    {

        $params = [
            ':id_produto' => $id_produto,
            ':id_usuario' => $id_usuario
        ];

        $this->db_connect();

        $results = $this->query(
            "SELECT cep.quantidade " .
                "FROM car_encomendas_produtos cep LEFT JOIN produtos p " .
                "ON cep.id_produto = p.id " .
                "WHERE p.id = :id_produto " .
                "AND cep.id_usuario = :id_usuario",
            $params
        );

        if ($results->affected_rows == 0) {

            $this->non_query(
                "INSERT INTO car_encomendas_produtos " .
                    "(id, id_produto, quantidade, id_usuario) " .
                    "VALUES (0, :id_produto, 0, :id_usuario)",
                $params
            );

        }

        $results = $this->query(
            "SELECT cep.quantidade " .
                "FROM car_encomendas_produtos cep LEFT JOIN produtos p " .
                "ON cep.id_produto = p.id " .
                "WHERE p.id = :id_produto " .
                "AND cep.id_usuario = :id_usuario",
            $params
        );

        $car_quantidade = $results->results[0]->quantidade;
        
        $results = $this->non_query(
            "UPDATE car_encomendas_produtos cep " .
                "LEFT JOIN produtos p ON cep.id_produto = p.id " .
                "SET cep.quantidade = cep.quantidade + 1 " .
                "WHERE cep.id_usuario = :id_usuario " .
                "AND cep.id_produto = :id_produto " .
                "AND p.p_deleted_at IS NULL " .
                "AND p.quantidade_disponivel > $car_quantidade",
            $params
        );
        
        return $results;
    }

    public function remover_carrinho_query($id_produto, $id_usuario)
    {

        $params = [
            ':id_produto' => $id_produto,
            ':id_usuario' => $id_usuario
        ];

        $this->db_connect();
        $this->non_query(
            "UPDATE car_encomendas_produtos cep " .
                "SET quantidade = quantidade - 1 " .
                "WHERE cep.id_usuario = :id_usuario " .
                "AND cep.id_produto = :id_produto " .
                "AND quantidade >= 1",
            $params
        );
        $this->non_query(
            "DELETE FROM car_encomendas_produtos WHERE quantidade = 0"
        );
    }

    public function salvando_compra_banco_dados($id_usuario)
    {

        $params = [
            ':id_usuario' => $id_usuario
        ];

        $this->db_connect();
        $results = $this->non_query(
            "INSERT INTO encomendas " .
                "(id, id_usuario, data_hora) " .
                "VALUES (0, :id_usuario, NOW())",
            $params
        );

        $id_encomenda = $results->last_id;

        $results = $this->query(
            "SELECT cep.id_produto, p.preco, cep.quantidade " .
                "FROM car_encomendas_produtos cep LEFT JOIN produtos p " .
                "ON cep.id_produto = p.id"
        );

        $dados = $results->results;

        foreach ($dados as $dado) {
            $results = $this->non_query(
                "INSERT INTO encomendas_produtos " .
                    "(id, id_encomenda, id_produto, preco_pago, quantidade) " .
                    "VALUES (0, $id_encomenda, $dado->id_produto, " .
                    "$dado->preco, $dado->quantidade)"
            );
        }
    }

    public function diminuindo_quantidade_disponivel($id_usuario)
    {

        $params = [
            ':id_usuario' => $id_usuario
        ];

        $this->db_connect();
        $this->non_query(
            "UPDATE car_encomendas_produtos cep LEFT JOIN " .
                "produtos p ON cep.id_produto = p.id " .
                "SET p.quantidade_disponivel = " .
                "p.quantidade_disponivel - cep.quantidade " .
                "WHERE cep.id_usuario = :id_usuario " .
                "AND p.p_deleted_at IS NULL ",
            $params
        );

        $results = $this->non_query(
            "UPDATE produtos SET " .
                "p_deleted_at = NOW() " .
                "WHERE quantidade_disponivel < 1 " .
                "AND p_deleted_at IS NULL"
        );
    }

    public function limpar_carrinho($id_usuario)
    {

        $params = [
            ':id_usuario' => $id_usuario
        ];

        $this->db_connect();
        $this->non_query(
            "DELETE FROM car_encomendas_produtos " .
                "WHERE id_usuario = :id_usuario",
            $params
        );
    }

    public function carregar_historico($id_usuario)
    {

        $params = [
            ':id_usuario' => $id_usuario
        ];

        $this->db_connect();

        $results = $this->query(
            "SELECT encomendas.id " .
                "FROM encomendas WHERE id_usuario = :id_usuario",
            $params
        );

        $results3 = $this->query(
            "SELECT p.id_vendedor " .
                "FROM produtos p LEFT JOIN
                encomendas_produtos ep ON p.id = ep.id_produto
                LEFT JOIN encomendas e ON e.id = ep.id_encomenda
                WHERE e.id_usuario = :id_usuario",
            $params
        );

        $vendedor = $results3->results;
        $encomendas = $results->results;
        $results2 = [];
        for ($i = 0; $i < count($encomendas); $i++) {

            $a = $encomendas[$i]->id;
            $b = $vendedor[$i]->id_vendedor;
            $results = $this->query(
                "SELECT p.endereco_imagem, p.nome_produto, " .
                    "uk.name AS nome_vendedor, " .
                    "uk.estado, uk.cidade, " .
                    "ep.preco_pago, ep.quantidade, e.data_hora " .
                    "FROM encomendas e LEFT JOIN encomendas_produtos ep " .
                    "ON e.id = ep.id_encomenda " .
                    "LEFT JOIN produtos p ON ep.id_produto = p.id " .
                    "LEFT JOIN usuarios_kit uk ON p.id_vendedor = uk.id_usuario " .
                    "WHERE uk.id_usuario = $b " .
                    "AND e.id = $a"
            );

            array_push($results2, $results->results);
        }

        return $results2;
    }

    public function guardando_anuncio_nabd($post, $imagem) {
     
        $params = [
            ':id_vendedor' => $_SESSION['user']->id,
            ':nome_produto' => $post['nome_produto'],
            ':categoria' => $post['categoria'],
            ':preco' => $post['preco'],
            ':quantidade_disponivel' => $post['quantidade_disponivel'],
            ':imagem_file' => $imagem,
            ':complemento' => $post['complemento']
        ];

        $this->db_connect();
        $results = $this->non_query(
            "INSERT INTO produtos " .
                "(id, nome_produto, preco, categoria, quantidade_disponivel, " .
                "id_vendedor, complemento, endereco_imagem, p_created_at, p_deleted_at) " .
                "VALUES (0, :nome_produto, :preco, :categoria, :quantidade_disponivel, " .
                ":id_vendedor, :complemento, :imagem_file, NOW(), NULL)",
            $params
        );
    }
}
