<?php if (is_admin()) { ?>

    <div class="label-bloco-admin">
        Lista de Compras
    </div>

<?php } else { ?>

    <div class="cc-calculator cc-calculator--shopping-list">

        <div class="title">
            <h2>Lista de Compras</h2>
        </div>

        <div class="content">
            <div class="area-add">
                <div class="form-item">
                    <input type="text" id="produto" placeholder="Nome do Produto">
                </div>
                <div class="form-item">
                    <input type="text" id="valor" placeholder="Valor" class="money">
                </div>
                <button class="button" onclick="adicionarProduto()">Adicionar</button>
            </div>
            <table class="table-results">
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Valor</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody id="lista-produtos"></tbody>
            </table>
            <div class="total">Total: R$ <span id="total">0,00</span></div>
        </div>

    </div>

    <script>
        document.addEventListener("DOMContentLoaded", carregarLista);

        function adicionarProduto() {
            let produto = document.getElementById('produto').value.trim();
            let valorInput = document.getElementById('valor');
            let valor = valorInput.value.replace('R$ ', '').replace('.', '').replace(',', '.');

            if (produto === '' || isNaN(valor) || valor <= 0) {
                alert('Por favor, insira um nome válido e um valor maior que zero.');
                return;
            }

            let tabela = document.getElementById('lista-produtos');
            let linha = tabela.insertRow();
            let cel1 = linha.insertCell(0);
            let cel2 = linha.insertCell(1);
            let cel3 = linha.insertCell(2);

            cel1.innerText = produto;
            cel2.innerText = `R$ ${parseFloat(valor).toFixed(2).replace('.', ',')}`;
            cel3.innerHTML = `<button onclick="removerProduto(this, ${valor})"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2C6.49 2 2 6.49 2 12C2 17.51 6.49 22 12 22C17.51 22 22 17.51 22 12C22 6.49 17.51 2 12 2ZM15.36 14.3C15.65 14.59 15.65 15.07 15.36 15.36C15.21 15.51 15.02 15.58 14.83 15.58C14.64 15.58 14.45 15.51 14.3 15.36L12 13.06L9.7 15.36C9.55 15.51 9.36 15.58 9.17 15.58C8.98 15.58 8.79 15.51 8.64 15.36C8.35 15.07 8.35 14.59 8.64 14.3L10.94 12L8.64 9.7C8.35 9.41 8.35 8.93 8.64 8.64C8.93 8.35 9.41 8.35 9.7 8.64L12 10.94L14.3 8.64C14.59 8.35 15.07 8.35 15.36 8.64C15.65 8.93 15.65 9.41 15.36 9.7L13.06 12L15.36 14.3Z"/></svg></button>`;

            salvarProduto(produto, valor);
            atualizarTotal(parseFloat(valor));
            valorInput.value = '';
            document.getElementById('produto').value = '';
        }

        function removerProduto(botao, valor) {
            let linha = botao.parentNode.parentNode;
            let produto = linha.cells[0].innerText;
            linha.parentNode.removeChild(linha);
            atualizarTotal(-valor);
            removerDoStorage(produto);
        }

        function atualizarTotal(valor) {
            let totalAtual = parseFloat(document.getElementById('total').innerText.replace(',', '.'));
            let novoTotal = totalAtual + valor;
            document.getElementById('total').innerText = novoTotal.toFixed(2).replace('.', ',');
            localStorage.setItem("totalListaCompras", novoTotal.toFixed(2));
        }

        function salvarProduto(produto, valor) {
            let lista = JSON.parse(localStorage.getItem("listaCompras")) || [];
            lista.push({
                produto,
                valor
            });
            localStorage.setItem("listaCompras", JSON.stringify(lista));
        }

        function removerDoStorage(produto) {
            let lista = JSON.parse(localStorage.getItem("listaCompras")) || [];
            lista = lista.filter(item => item.produto !== produto);
            localStorage.setItem("listaCompras", JSON.stringify(lista));
        }

        function carregarLista() {
            let lista = JSON.parse(localStorage.getItem("listaCompras")) || [];
            let tabela = document.getElementById('lista-produtos');
            let total = parseFloat(localStorage.getItem("totalListaCompras")) || 0;
            document.getElementById('total').innerText = total.toFixed(2).replace('.', ',');

            lista.forEach(item => {
                let linha = tabela.insertRow();
                let cel1 = linha.insertCell(0);
                let cel2 = linha.insertCell(1);
                let cel3 = linha.insertCell(2);

                cel1.innerText = item.produto;
                cel2.innerText = `R$ ${parseFloat(item.valor).toFixed(2).replace('.', ',')}`;
                cel3.innerHTML = `<button onclick="removerProduto(this, ${item.valor})"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2C6.49 2 2 6.49 2 12C2 17.51 6.49 22 12 22C17.51 22 22 17.51 22 12C22 6.49 17.51 2 12 2ZM15.36 14.3C15.65 14.59 15.65 15.07 15.36 15.36C15.21 15.51 15.02 15.58 14.83 15.58C14.64 15.58 14.45 15.51 14.3 15.36L12 13.06L9.7 15.36C9.55 15.51 9.36 15.58 9.17 15.58C8.98 15.58 8.79 15.51 8.64 15.36C8.35 15.07 8.35 14.59 8.64 14.3L10.94 12L8.64 9.7C8.35 9.41 8.35 8.93 8.64 8.64C8.93 8.35 9.41 8.35 9.7 8.64L12 10.94L14.3 8.64C14.59 8.35 15.07 8.35 15.36 8.64C15.65 8.93 15.65 9.41 15.36 9.7L13.06 12L15.36 14.3Z"/></svg></button>`;
            });
        }
    </script>

<?php } ?>