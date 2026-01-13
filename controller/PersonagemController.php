<?php
    require_once __DIR__ . '/../model/Personagem.php';
    require_once __DIR__ . '/../model/dao/PersonagemDAO.php';

    class PersonagemController
    {
        public function listar()
        {
            $personagemdao = new PersonagemDAO();
            $personagens = $personagemdao->listar();
            $_REQUEST['personagens'] = $personagens;
            require_once __DIR__ . '/../view/personagem_view.php';
        }

        public function criar()
        {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $personagem = new Personagem();
                $personagemdao = new PersonagemDAO();
                $personagem->setNome($_POST['nome']);
                $personagem->setPlayer($_POST['player']);
                $personagem->setClasse($_POST['classe']);
                $personagem->setForca($_POST['forca']);
                $personagem->setAgilidade($_POST['agilidade']);
                $personagem->setVigor($_POST['vigor']);
                $personagem->setPresenca($_POST['presenca']);
                $personagem->setArma($_POST['arma']);
                $personagem->calcularStatusIniciais();
                $personagemdao->salvar($personagem);
                header('Location: index.php');
                exit();
            }
            require_once __DIR__ . '/../view/personagem_form.php';
        }

        public function excluir()
        {
            $personagem = new Personagem();
            $personagemdao = new PersonagemDAO();
            $personagem->setId($_GET['id']);
            $personagemdao->excluir($personagem);
            header('Location: index.php');
            exit();
        }

        public function editar()
        {
            $personagem = new Personagem();
            $personagemdao = new PersonagemDAO();
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $personagem->setId($_POST['id']);
                $personagem->setNome($_POST['nome']);
                $personagem->setPlayer($_POST['player']);
                $personagem->setClasse($_POST['classe']);
                $personagem->setForca($_POST['forca']);
                $personagem->setAgilidade($_POST['agilidade']);
                $personagem->setVigor($_POST['vigor']);
                $personagem->setPresenca($_POST['presenca']);
                $personagem->setArma($_POST['arma']);
                $personagem->calcularStatusIniciais();
                $personagemdao->atualizar($personagem);
                header('Location: index.php');
                exit();
            } else {
                $personagem->setId($_GET['id']);
                $personagem = $personagemdao->buscarporId($personagem->getId());
                $_REQUEST['personagem'] = $personagem;
                require_once __DIR__ . '/../view/personagem_form.php';
            }
        }

        public function rolarDados()
        {
            $personagem = new Personagem();
            $personagemdao = new PersonagemDAO();
            $personagem->setId($_GET['id']);
            $personagem = $personagemdao->buscarporId($personagem->getId());
            $_REQUEST['personagem'] = $personagem;
            require_once __DIR__ . '/../view/personagem_rolar.php';
        }
    }