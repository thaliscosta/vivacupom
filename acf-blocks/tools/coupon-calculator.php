<?php if (is_admin()) { ?>

    <div class="label-bloco-admin">
        Calculadora de Cupons
    </div>

<?php } else { ?>

    <div class="cc-calculator">

        <div class="title">
            <h2>Calculadora de Desconto</h2>
        </div>

        <div class="content">
            <div class="grid grid-2">
                <div class="form-item">
                    <label for="preco-original">Preço Original (R$):</label>
                    <input type="text" id="preco-original" placeholder="Digite o preço" step="0.01" class="money">
                </div>

                <div class="form-item">
                    <label for="desconto">Desconto (%):</label>
                    <input type="number" id="desconto" placeholder="Digite a porcentagem" step="0.1">
                </div>
            </div>

            <div class="result" id="resultado">Preencha os campos acima para visualizar o desconto.</div>
        </div>

    </div>


    <script>
        function calcularDesconto() {

            var precoOriginal = $('#preco-original').maskMoney('unmasked')[0] || 0;
            var desconto = parseFloat(document.getElementById("desconto").value) || 0;

            if (precoOriginal <= 0 || desconto <= 0) {
                document.getElementById("resultado").innerText = "Por favor, preencha o preço e a porcentagem corretamente.";
                return;
            }

            var valorDesconto = (precoOriginal * desconto) / 100;
            var precoFinal = precoOriginal - valorDesconto;

            document.getElementById("resultado").innerText =
                "Preço com desconto: R$ " + precoFinal.toLocaleString('pt-BR', {
                    minimumFractionDigits: 2
                }) + "\n" +
                "Você economizou: R$ " + valorDesconto.toLocaleString('pt-BR', {
                    minimumFractionDigits: 2
                });
        }

        document.getElementById("preco-original").addEventListener("input", calcularDesconto);
        document.getElementById("desconto").addEventListener("input", calcularDesconto);
    </script>

<?php } ?>