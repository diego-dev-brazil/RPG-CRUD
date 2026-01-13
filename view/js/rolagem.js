
    function rolarDados(nomeAtributo, quantidade) {
        const modal = document.getElementById('resultadoModal');
        const titulo = document.getElementById('modalTitulo');
        const valorFinal = document.getElementById('modalValor');
        const detalhes = document.getElementById('modalDetalhes');
        let resultados = [];
        let resultadoFinal = 0;

        quantidade = parseInt(quantidade);

        if (quantidade == 0) {
            let d1 = Math.floor(Math.random() * 20) + 1;
            let d2 = Math.floor(Math.random() * 20) + 1;
            resultados = [d1, d2];
            resultadoFinal = Math.min(d1, d2);
            detalhes.innerText = `Atributo 0 (Pega o Menor): [${d1}, ${d2}]`;
        } 
        else if (quantidade < 0) {
            for (let i = 0; i >= quantidade-1; i--) {
                resultados.push(Math.floor(Math.random() * 20) + 1);
            }
            resultadoFinal = Math.min(...resultados);
            quantidade *= -1;
            detalhes.innerText = `Atributo ${quantidade} vez(es) menor que 0 (pega o menor): [${resultados.join(', ')}]`;
        }
        else {
            for (let i = 0; i < quantidade; i++) {
                resultados.push(Math.floor(Math.random() * 20) + 1);
            }
            resultadoFinal = Math.max(...resultados);
            detalhes.innerText = `Dados rolados: [${resultados.join(', ')}]`;
        }
        titulo.innerText = `Teste de ${nomeAtributo}`;
        valorFinal.innerText = resultadoFinal;

        valorFinal.classList.remove('resultado-critico', 'resultado-desastre', 'resultado-normal');
                
        if (resultadoFinal === 20) {
            valorFinal.classList.add('resultado-critico');
        } else if (resultadoFinal === 1) {
            valorFinal.classList.add('resultado-desastre');
        } else {
            valorFinal.classList.add('resultado-normal');
        }

        modal.style.display = 'flex';
    }

    function fecharModal() {
        document.getElementById('resultadoModal').style.display = 'none';
    }        
