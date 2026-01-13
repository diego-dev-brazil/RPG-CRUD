<?php
require_once __DIR__ . '/../../util/Conexao.php';
require_once __DIR__ . '/../Personagem.php';

class PersonagemDAO {

    public function salvar(Personagem $personagem)
    {
        $conn = Conexao::getConexao();
        $sql = "INSERT INTO personagem (nome, player, classe, forca, agilidade, vigor, presenca, hp, pe, sanidade, defesa, arma) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $statement = $conn->prepare($sql);
        $statement->bind_param(
            "sssiiiiiiiis", 
            $personagem->getNome(), 
            $personagem->getPlayer(), 
            $personagem->getClasse(), 
            $personagem->getForca(), 
            $personagem->getAgilidade(), 
            $personagem->getVigor(), 
            $personagem->getPresenca(),
            $personagem->getHp(),
            $personagem->getPe(),
            $personagem->getSanidade(),
            $personagem->getDefesa(),
            $personagem->getArma()
        );
        
        $statement->execute();
        $statement->close();
        $conn->close();
    }

    public function atualizar(Personagem $personagem)
    {
        $conn = Conexao::getConexao();
        $sql = "UPDATE personagem SET nome=?, player=?, classe=?, forca=?, agilidade=?, vigor=?, presenca=?, hp=?, pe=?, sanidade=?, defesa=?, arma=? WHERE id=?";
        
        $statement = $conn->prepare($sql);
        $statement->bind_param(
            "sssiiiiiiiisi", 
            $personagem->getNome(), 
            $personagem->getPlayer(), 
            $personagem->getClasse(), 
            $personagem->getForca(), 
            $personagem->getAgilidade(), 
            $personagem->getVigor(), 
            $personagem->getPresenca(),
            $personagem->getHp(),
            $personagem->getPe(),
            $personagem->getSanidade(),
            $personagem->getDefesa(),
            $personagem->getArma(),
            $personagem->getId()
        );
        
        $statement->execute();
        $statement->close();
        $conn->close();
    }

    public function listar()
    {
        $conn = Conexao::getConexao();
        $resultado = $conn->query("SELECT * FROM personagem");
        
        $personagens = [];
        
        while ($linha = $resultado->fetch_assoc()) {
            $personagem = new Personagem();
            $personagem->setId($linha['id']);
            $personagem->setNome($linha['nome']);
            $personagem->setPlayer($linha['player']);
            $personagem->setClasse($linha['classe']);
            $personagem->setForca($linha['forca']);
            $personagem->setAgilidade($linha['agilidade']);
            $personagem->setVigor($linha['vigor']);
            $personagem->setPresenca($linha['presenca']);
            $personagem->setHp($linha['hp']);
            $personagem->setPe($linha['pe']);
            $personagem->setSanidade($linha['sanidade']);
            $personagem->setDefesa($linha['defesa']);
            $personagem->setArma($linha['arma']);
            
            $personagens[] = $personagem;
        }
        $conn->close();
        return $personagens;
    }
    public function excluir(Personagem $personagem)
    {
        $conn = Conexao::getConexao();
        $sql = "DELETE FROM personagem WHERE id = ?";
        
        $statement = $conn->prepare($sql);
        $statement->bind_param("i", $personagem->getId());
        
        $statement->execute();
        $statement->close();
        $conn->close();
    }
    public function buscarPorId($id)
    {
        $conn = Conexao::getConexao();
        $statement = $conn->prepare("SELECT * FROM personagem WHERE id = ?");
        $statement->bind_param("i", $id);
        $statement->execute();
        $resultado = $statement->get_result();
        $personagem = $resultado->fetch_object('Personagem');
        $statement->close();
        $conn->close();
        return $personagem;
    }
}