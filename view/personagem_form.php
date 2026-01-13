<?php
    $personagem = isset($_REQUEST['personagem']) ? $_REQUEST['personagem'] : null;
?>
    <!DOCTYPE html>
    <html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Ficha de Personagem</title>
        <link rel="stylesheet" href="view/estilos/style.css">
    </head>
    <body>

        <h1><?php echo $personagem ? 'Editar Agente' : 'Novo Agente'; ?></h1>

        <div class="ficha-container">
            
            <form action="index.php?action=<?php echo $personagem ? 'editar' : 'criar'; ?>" method="post">

                <?php if ($personagem): ?>
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($personagem->getId()); ?>">
                <?php endif; ?>

                <div class="row-group">
                    <div class="input-group">
                        <label>Personagem</label>
                        <input type="text" name="nome" value="<?php echo $personagem ? htmlspecialchars($personagem->getNome()) : ''; ?>" required placeholder="Nome do Agente">
                    </div>
                    <div class="input-group">
                        <label>Jogador</label>
                        <input type="text" name="player" value="<?php echo $personagem ? htmlspecialchars($personagem->getPlayer()) : ''; ?>" required placeholder="Seu Nome">
                    </div>
                </div>

                <div class="input-group full-width">
                    <label>Classe</label>
                    <select name="classe" required>
                        <option value="">Escolha uma Classe...</option>
                        <option value="Combatente" <?php echo ($personagem && $personagem->getClasse() == 'Combatente') ? 'selected' : ''; ?>>Combatente</option>
                        <option value="Especialista" <?php echo ($personagem && $personagem->getClasse() == 'Especialista') ? 'selected' : ''; ?>>Especialista</option>
                        <option value="Ocultista" <?php echo ($personagem && $personagem->getClasse() == 'Ocultista') ? 'selected' : ''; ?>>Ocultista</option>
                    </select>
                </div>

                <div class="atributos-section">
                    <h3>Atributos</h3>
                    <div class="pentagrama">
                        
                        <div class="attr-circle">
                            <label>AGI</label>
                            <input type="number" name="agilidade" value="<?php echo $personagem ? htmlspecialchars($personagem->getAgilidade()) : '0'; ?>" required>
                        </div>

                        <div class="attr-circle">
                            <label>FOR</label>
                            <input type="number" name="forca" value="<?php echo $personagem ? htmlspecialchars($personagem->getForca()) : '0'; ?>" required>
                        </div>

                        <div class="attr-circle">
                            <label>VIG</label>
                            <input type="number" name="vigor" value="<?php echo $personagem ? htmlspecialchars($personagem->getVigor()) : '0'; ?>" required>
                        </div>

                        <div class="attr-circle">
                            <label>PRE</label>
                            <input type="number" name="presenca" value="<?php echo $personagem ? htmlspecialchars($personagem->getPresenca()) : '0'; ?>" required>
                        </div>
                    </div>
                    <small>Distribua seus pontos</small>
                </div>

                <div class="input-group full-width" id="arma">
                    <label>Arma Principal</label>
                    <input type="text" name="arma" value="<?php echo $personagem ? htmlspecialchars($personagem->getArma()) : ''; ?>" placeholder="Ex: Revólver, Katana...">
                </div>

                <div class="actions">
                    <button type="submit" class="btn-save"><?php echo $personagem ? 'Salvar Dados' : 'Criar Personagem'; ?></button>
                    <a href="index.php"><button type="button" class="btn-cancel">Cancelar</button></a>
                </div>

            </form>
        </div>

    </body>
    </html>