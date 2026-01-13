<?php
    $personagens = $_REQUEST['personagens'];
?>
    <!DOCTYPE html>
    <html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Lista de Personagens</title>
        <link rel="stylesheet" href="view/estilos/style.css">
    </head>
    <body>

        <h1>Lista de Personagens RPG</h1>

        <a href="index.php?action=criar"><button>Adicionar Novo Personagem</button></a>
        
        <br><br>

        <table> 
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Player</th>
                    <th>Classe</th>
                    <th>FOR</th>
                    <th>AGI</th>
                    <th>VIG</th>
                    <th>PRE</th>
                    <th>HP</th>
                    <th>PE</th>
                    <th>SAN</th>
                    <th>DEF</th>
                    <th>Arma</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($personagens as $personagem): ?>
                <tr>
                    <td><?php echo htmlspecialchars($personagem->getId()); ?></td>
                    <td><?php echo htmlspecialchars($personagem->getNome()); ?></td>
                    <td><?php echo htmlspecialchars($personagem->getPlayer()); ?></td>
                    <td><?php echo htmlspecialchars($personagem->getClasse()); ?></td>
                    
                    <td><?php echo htmlspecialchars($personagem->getForca()); ?></td>
                    <td><?php echo htmlspecialchars($personagem->getAgilidade()); ?></td>
                    <td><?php echo htmlspecialchars($personagem->getVigor()); ?></td>
                    <td><?php echo htmlspecialchars($personagem->getPresenca()); ?></td>
                    
                    <td><strong><?php echo htmlspecialchars($personagem->getHp()); ?></strong></td>
                    <td><strong><?php echo htmlspecialchars($personagem->getPe()); ?></strong></td>
                    <td><strong><?php echo htmlspecialchars($personagem->getSanidade()); ?></strong></td>
                    <td><strong><?php echo htmlspecialchars($personagem->getDefesa()); ?></strong></td>
                    
                    <td><?php echo htmlspecialchars($personagem->getArma()); ?></td>
                    
                    <td>
                        <a href="index.php?action=rolarDados&id=<?php echo $personagem->getId(); ?>">
                            <button id=botaodado type="button">
                                🎲 Dados
                            </button>
                        </a>

                        <a href="index.php?action=editar&id=<?php echo $personagem->getId(); ?>">
                            <button type="button">Editar</button>
                        </a>
                        
                        <a href="index.php?action=excluir&id=<?php echo $personagem->getId(); ?>" 
                        onclick="return confirm('Tem certeza que deseja matar este personagem permanentemente?')">
                            <button type="button">Excluir</button>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </body>
    </html>