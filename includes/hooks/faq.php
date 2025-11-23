<?php

function cc_add_faq_schema_to_head()
{
    $id = is_tax() ? get_queried_object_id() : get_the_ID();
    $faq = get_field('faq', $id);

    if (is_array($faq) && !empty($faq)) {
        $faq_schema = [
            "@context" => "https://schema.org",
            "@graph" => [
                [
                    "@type" => "WebPage",
                    "@id"   => get_permalink($id),
                    "name"  => get_the_title($id),
                    "mainEntity" => [
                        [
                            "@type" => "FAQSection",
                            "name"  => "Perguntas Frequentes",
                            "hasPart" => []
                        ]
                    ]
                ]
            ]
        ];

        foreach ($faq as $item) {
            $faq_schema["@graph"][0]["mainEntity"][0]["hasPart"][] = [
                "@type" => "Question",
                "name" => esc_html($item['title']),
                "acceptedAnswer" => [
                    "@type" => "Answer",
                    "text" => esc_html($item['text'])
                ]
            ];
        }

        echo '<script type="application/ld+json">' . json_encode($faq_schema, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . '</script>';
    }
}
add_action('wp_head', 'cc_add_faq_schema_to_head');
