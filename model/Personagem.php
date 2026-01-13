<?php
    Class Personagem{
        private $id;
        private $nome;
        private $player;
        private $classe;
        private $forca;
        private $agilidade;
        private $vigor;
        private $presenca;
        private $hp;
        private $pe;
        private $sanidade;
        private $defesa;
        private $arma;

        public function calcularStatusIniciais() {
        $this->defesa = 10 + (int)$this->agilidade; 
        $classeFormatada = strtolower($this->classe); 

        switch ($classeFormatada) {
            case 'combatente':
                $this->hp = 20 + (int)$this->vigor;
                $this->pe = 2 + (int)$this->presenca;
                $this->sanidade = 12;
                break;

            case 'especialista':
                $this->hp = 16 + (int)$this->vigor;
                $this->pe = 3 + (int)$this->presenca;
                $this->sanidade = 16;
                break;

            case 'ocultista':
                $this->hp = 12 + (int)$this->vigor;
                $this->pe = 4 + (int)$this->presenca;
                $this->sanidade = 20;
                break;
            
            default:
                $this->hp = 0;
                $this->pe = 0;
                $this->sanidade = 0;
                break;
        }
    }

        public function getId(){
            return $this->id;
        }
        public function setId($id){
            $this->id = $id;
        }

        public function getNome(){
            return $this->nome;
        }
        public function setNome($nome){
            $this->nome = $nome;
        }
        public function getPlayer(){
            return $this->player;
        }
        public function setPlayer($player){
            $this->player = $player;
        }
        public function getClasse(){
            return $this->classe;
        }
        public function setClasse($classe){
            $this->classe = $classe;
        }
        public function getForca(){
            return $this->forca;
        }
        public function setForca($forca){
            $this->forca = $forca;
        }
        public function getAgilidade(){
            return $this->agilidade;
        }
        public function setAgilidade($agilidade){
            $this->agilidade = $agilidade;
        }
        public function getVigor(){
            return $this->vigor;
        }
        public function setVigor($vigor){
            $this->vigor = $vigor;
        }
        public function getPresenca(){
            return $this->presenca;
        }
        public function setPresenca($presenca){
            $this->presenca = $presenca;
        }
        public function getHp(){
            return $this->hp;
        }
        public function setHp($hp){
            
            $this->hp = $hp;
        }
        public function getPe(){
            return $this->pe;
        }
        public function setPe($pe){
            $this->pe = $pe;
        }

        public function getSanidade(){
            return $this->sanidade;
        }
        public function setSanidade($sanidade){
            $this->sanidade = $sanidade;
        }

        public function getDefesa(){
            return $this->defesa;
        }
        public function setDefesa($defesa){
             $this->defesa = $defesa;
        }

        public function getArma(){
            return $this->arma;
        }
        public function setArma($arma){
            $this->arma= $arma;
        }
        
    }