<?php
if (!defined('ABSPATH')) exit;

class ThemeGeradorDeCupons
{

    public function __construct()
    {
        add_action('admin_menu', [$this, 'register_menu']);
        add_action('admin_post_importar_cupons', [$this, 'importar_cupons']);
    }

    public function register_menu()
    {
        add_menu_page(
            'Gerador de Cupons',
            'Gerador de Cupons',
            'manage_options',
            'gerador-de-cupons',
            [$this, 'render_page'],
            'dashicons-tickets-alt',
            26
        );
    }

    public function render_page()
    {
        $lojas = get_terms([
            'taxonomy' => 'loja',
            'hide_empty' => false,
        ]);
?>
        <div class="wrap">
            <h1>Gerador de Cupons</h1>

            <?php if (isset($_GET['importado'])): ?>
                <div class="notice notice-success is-dismissible">
                    <p><strong>Cupons importados com sucesso!</strong></p>
                </div>
            <?php endif; ?>

            <style>
                #cupons-repeater input,
                #cupons-repeater select,
                #cupons-repeater textarea {
                    width: 600px !important;
                    max-width: 100%;
                }

                .geral-config {
                    border: 2px solid #2271b1;
                    padding: 15px;
                    border-radius: 8px;
                    margin-bottom: 25px;
                    background: #f8f9ff;
                }

                .geral-config h2 {
                    margin-top: 0;
                }
            </style>

            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <input type="hidden" name="action" value="importar_cupons">

                <div class="geral-config">
                    <h2>Configurações Gerais (opcional)</h2>
                    <p>Se definir estes campos, todos os cupons usarão estes valores,
                        a menos que você preencha campos individuais diferentes.</p>

                    <label><strong>Loja Geral:</strong></label><br>
                    <select name="loja_geral">
                        <option value="">Nenhuma</option>
                        <?php foreach ($lojas as $loja): ?>
                            <option value="<?php echo esc_attr($loja->term_id); ?>"><?php echo esc_html($loja->name); ?></option>
                        <?php endforeach; ?>
                    </select><br><br>

                    <label><strong>Link Afiliado Geral:</strong></label><br>
                    <input type="url" name="link_afiliado_geral" style="width:600px;"><br>
                </div>

                <div id="cupons-repeater">
                    <div class="cupom-item" style="margin-bottom:20px;border:1px solid #ccc;padding:15px;border-radius:8px;">
                        <h3 style="margin-top:0;">Cupom</h3>

                        <label><strong>Título:</strong></label><br>
                        <input type="text" name="cupons[0][titulo]" required><br><br>

                        <label><strong>Loja (opcional):</strong></label><br>
                        <select name="cupons[0][loja]">
                            <option value="">Usar loja geral</option>
                            <?php foreach ($lojas as $loja): ?>
                                <option value="<?php echo esc_attr($loja->term_id); ?>"><?php echo esc_html($loja->name); ?></option>
                            <?php endforeach; ?>
                        </select><br><br>

                        <label><strong>Código:</strong></label><br>
                        <input type="text" name="cupons[0][codigo_cupom]"><br><br>

                        <label><strong>Link Afiliado (opcional):</strong></label><br>
                        <input type="url" name="cupons[0][link_afiliado]"><br><br>

                        <label><strong>Texto da Oferta:</strong></label><br>
                        <textarea name="cupons[0][texto_oferta]"></textarea><br><br>

                        <label><strong>Parágrafo Topo:</strong></label><br>
                        <textarea name="cupons[0][paragrafo_topo]"></textarea><br><br>

                        <button type="button" class="button remover-cupom">Remover</button>
                    </div>
                </div>

                <button type="button" id="add-cupom" class="button button-secondary">+ Adicionar Cupom</button>
                <br><br>
                <input type="submit" value="Importar Cupons" class="button button-primary button-large">
            </form>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const container = document.getElementById('cupons-repeater');
                const addBtn = document.getElementById('add-cupom');
                let count = 1;

                addBtn.addEventListener('click', function() {
                    const clone = container.firstElementChild.cloneNode(true);
                    clone.querySelectorAll('input, select, textarea').forEach(input => {
                        const name = input.getAttribute('name');
                        input.value = '';
                        input.setAttribute('name', name.replace(/\[\d+\]/, '[' + count + ']'));
                    });
                    container.appendChild(clone);
                    count++;
                });

                container.addEventListener('click', function(e) {
                    if (e.target.classList.contains('remover-cupom') && container.children.length > 1) {
                        e.target.closest('.cupom-item').remove();
                    }
                });
            });
        </script>
<?php
    }

    public function importar_cupons()
    {
        if (!current_user_can('manage_options')) wp_die('Acesso negado.');

        if (empty($_POST['cupons'])) {
            wp_redirect($_SERVER['HTTP_REFERER']);
            exit;
        }

        $cupons = $_POST['cupons'];
        $loja_geral = !empty($_POST['loja_geral']) ? intval($_POST['loja_geral']) : null;
        $link_afiliado_geral = !empty($_POST['link_afiliado_geral']) ? esc_url_raw($_POST['link_afiliado_geral']) : null;

        foreach ($cupons as $cupom) {
            $titulo = sanitize_text_field($cupom['titulo']);
            if (empty($titulo)) continue;

            // Evita duplicado
            $existe = get_page_by_title($titulo, OBJECT, 'cupom');
            if ($existe) continue;

            $novo_id = wp_insert_post([
                'post_type' => 'cupom',
                'post_title' => $titulo,
                'post_status' => 'publish',
            ]);

            if (is_wp_error($novo_id)) continue;

            // Loja (usa a individual ou a geral)
            $loja = !empty($cupom['loja']) ? intval($cupom['loja']) : $loja_geral;
            if ($loja) wp_set_object_terms($novo_id, $loja, 'loja');

            // Link afiliado (individual ou geral)
            $link_final = !empty($cupom['link_afiliado']) ? esc_url_raw($cupom['link_afiliado']) : $link_afiliado_geral;

            // Tipo de cupom: se tiver código → "codigo", senão → "link"
            $tipo_cupom = !empty($cupom['codigo_cupom']) ? 'codigo' : 'link';

            // Campos ACF
            update_field('codigo_cupom', sanitize_text_field($cupom['codigo_cupom']), $novo_id);
            update_field('link_afiliado', $link_final, $novo_id);
            update_field('texto_oferta', sanitize_textarea_field($cupom['texto_oferta']), $novo_id);
            update_field('paragrafo_topo', sanitize_textarea_field($cupom['paragrafo_topo']), $novo_id);
            update_field('tipo_cupom', $tipo_cupom, $novo_id);
        }

        wp_redirect(admin_url('admin.php?page=gerador-de-cupons&importado=1'));
        exit;
    }
}

new ThemeGeradorDeCupons();
