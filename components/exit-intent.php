<?php
$defaults = [
    'logo'               => '',
    'title'              => 'Espere um pouco!',
    'text'               => 'Antes de sair, aproveite nossas melhores ofertas e cupons de desconto!',
    'button_link'        => '#',
    'button_text'        => 'Quero ver!',
    'bg_color'           => '#ffffff',
    'title_color'        => '#000000',
    'text_color'         => '#333333',
    'button_color'       => '#d22688',
    'button_text_color'  => '#ffffff',
    'overlay_color'      => 'rgba(0,0,0,0.6)',
];

$args = array_merge($defaults, $args ?? []);
?>

<div id="exit-intent-overlay" style="display:none; background:<?php echo esc_attr($args['overlay_color']); ?>;">
    <div id="exit-intent-modal" style="background:<?php echo esc_attr($args['bg_color']); ?>;">
        <?php if (!empty($args['logo'])) : ?>
            <img src="<?php echo esc_url($args['logo']); ?>" alt="Logo" class="exit-intent-logo">
        <?php endif; ?>

        <h2 style="color:<?php echo esc_attr($args['title_color']); ?>;"><?php echo esc_html($args['title']); ?></h2>
        <p style="color:<?php echo esc_attr($args['text_color']); ?>;"><?php echo esc_html($args['text']); ?></p>

        <a href="<?php echo esc_url($args['button_link']); ?>" class="exit-intent-btn"
            style="background:<?php echo esc_attr($args['button_color']); ?>; color:<?php echo esc_attr($args['button_text_color']); ?>;">
            <?php echo esc_html($args['button_text']); ?>
        </a>
    </div>
</div>

<style>
    #exit-intent-overlay {
        position: fixed;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        transition: opacity 0.3s ease;
        padding: 20px;
    }

    #exit-intent-modal {
        max-width: 400px;
        width: 100%;
        padding: 30px;
        border-radius: 16px;
        text-align: center;
        position: relative;
    }

    .exit-intent-logo {
        max-width: 120px;
        margin-bottom: 10px;
    }

    .exit-intent-btn {
        display: inline-block;
        padding: 12px 24px;
        margin-top: 15px;
        border-radius: 8px;
        font-weight: bold;
        text-decoration: none;
        transition: 0.3s;
    }

    .exit-intent-btn:hover {
        opacity: 0.8;
    }

    @media (max-width: 600px) {
        #exit-intent-modal {
            max-width: 90%;
            padding: 20px;
        }
    }
</style>

<script>
    (function() {
        let modalShown = false;
        let allowBack = false;

        const overlay = document.getElementById('exit-intent-overlay');

        function showExitModal() {
            if (modalShown) return;
            modalShown = true;
            overlay.style.display = 'flex';
            // Evita que o botão voltar saia imediatamente
            history.pushState({
                exitIntent: true
            }, document.title, location.href);
        }

        function closeModal() {
            overlay.style.display = 'none';
            allowBack = true;
            // Simula um "voltar" real depois que o modal é fechado
            history.back();
        }

        // Captura o botão voltar
        window.addEventListener('popstate', function(e) {
            if (!allowBack && !modalShown) {
                // Mostra o modal e cancela a navegação real
                showExitModal();
                history.pushState({
                    exitIntent: true
                }, document.title, location.href);
            } else if (modalShown && !allowBack) {
                // Se o modal estiver aberto e o usuário clicar em voltar de novo, não sai
                history.pushState({
                    exitIntent: true
                }, document.title, location.href);
            }
        });

        // Inicia com um state para travar o primeiro "voltar"
        history.pushState({
            initial: true
        }, document.title, location.href);

        // Fallbacks adicionais
        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'hidden') showExitModal();
        });

        document.addEventListener('mouseleave', e => {
            if (e.clientY < 10) showExitModal();
        });

        window.addEventListener('scroll', () => {
            if (window.scrollY / (document.body.scrollHeight - window.innerHeight) > 0.8) showExitModal();
        });

        // Fecha clicando fora
        overlay.addEventListener('click', e => {
            if (e.target.id === 'exit-intent-overlay') closeModal();
        });
    })();
</script>