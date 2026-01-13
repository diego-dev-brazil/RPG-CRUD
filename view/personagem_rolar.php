<?php
    $personagem = isset($_REQUEST['personagem']) ? $_REQUEST['personagem'] : null;
    if (!$personagem) { header('Location: index.php'); exit; }
?>
    <!DOCTYPE html>
    <html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Mesa de Rolagem</title>
        <link rel="stylesheet" href="view/estilos/style.css">
    </head>
    <body>

        <h1>Mesa Virtual: <?php echo htmlspecialchars($personagem->getNome()); ?></h1>

        <div class="ficha-container">
            
            <div class="row-group info-display">
                <div class="input-group">
                    <label>Personagem</label>
                    <h2><?php echo htmlspecialchars($personagem->getNome()); ?></h2>
                </div>
                <div class="input-group">
                    <label>Classe</label>
                    <h2><?php echo htmlspecialchars($personagem->getClasse()); ?></h2>
                </div>
            </div>

            <div class="atributos-section">
                <h3>Clique no Atributo para Rolar</h3>
                <div class="pentagrama">
                    
                    <div class="attr-circle" onclick="rolarDados('Agilidade', <?php echo $personagem->getAgilidade(); ?>)">
                        <label>AGI</label>
                        <span class="attr-number">
                            <?php echo $personagem->getAgilidade(); ?>
                        </span>
                    </div>

                    <div class="attr-circle" onclick="rolarDados('Força', <?php echo $personagem->getForca(); ?>)">
                        <label>FOR</label>
                        <span class="attr-number">
                            <?php echo $personagem->getForca(); ?>
                        </span>
                    </div>

                    <div class="attr-circle" onclick="rolarDados('Vigor', <?php echo $personagem->getVigor(); ?>)">
                        <label>VIG</label>
                        <span class="attr-number">
                            <?php echo $personagem->getVigor(); ?>
                        </span>
                    </div>

                    <div class="attr-circle" onclick="rolarDados('Presença', <?php echo $personagem->getPresenca(); ?>)">
                        <label>PRE</label>
                        <span class="attr-number">
                            <?php echo $personagem->getPresenca(); ?>
                        </span>
                    </div>
                </div>
            </div>

            <div id="actions2">
                <a href="index.php"><button type="button" class="btn-cancel">Voltar para Lista</button></a>
            </div>
        </div>

        <div id="resultadoModal" onclick="fecharModal()">
            <div class="modal-content" onclick="event.stopPropagation()">
                <h2 id="modalTitulo" class="modal-title">Rolando...</h2>
                
                <div class="dice-result" id="modalValor">20</div>
                
                <p class="dice-details" id="modalDetalhes">Dados: ...</p>
                <br>
                <button onclick="fecharModal()" class="btn-save">Fechar</button>
            </div>
        </div>
        <script src="view/js/rolagem.js"></script>
    </body>
    </html>