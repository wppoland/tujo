<?php
/**
 * PRO upsell content, generated from the plogins.com registry by
 * scripts/gen-pro-upsell.mjs. The admin upsell renders this; curate the
 * feature list to fit this plugin's settings screen (do not invent features).
 *
 * @package tujo-pro
 */

defined('ABSPATH') || exit;

return [
    'name'       => 'Tujo Pro',
    'url'        => 'https://plogins.com/tujo-pro/pricing/',
    'sellable'   => true,
    'price_from' => 29,
    'currency'   => 'EUR',
    'lead'       => [
        'en' => 'Four additions for repeat B2B buyers: pasted SKU lists, saved lists, customer prices and per-role forms.',
        'pl' => 'Cztery dodatki dla stałych klientów B2B: wklejanie SKU, zapisane listy, ceny klienta i formularze per rola.',
    ],
    'features'   => [
        [
            'en' => ['title' => 'Bulk SKU paste', 'desc' => 'Paste SKU and quantity lines via [rapid_bulk_paste] and add everything to the cart in one submit.'],
            'pl' => ['title' => 'Wklejanie SKU', 'desc' => 'Wklej listę SKU i ilości przez shortcode [rapid_bulk_paste] i dodaj wszystko do koszyka w jednym kroku.'],
        ],
        [
            'en' => ['title' => 'Saved order lists', 'desc' => 'Logged-in customers save named SKU lists, reload them into the paste box, and delete lists they no longer need.'],
            'pl' => ['title' => 'Zapisane listy zamówień', 'desc' => 'Zapisz wklejone linie SKU jako nazwaną listę i wczytaj ją przy kolejnym zamówieniu hurtowym.'],
        ],
        [
            'en' => ['title' => 'Customer-specific pricing', 'desc' => 'A fixed price per customer account or a percentage off per role, shown in the quick-order table and charged in the cart.'],
            'pl' => ['title' => 'Ceny dla klienta', 'desc' => 'Stała cena dla konta klienta albo rabat procentowy dla roli, widoczne w tabeli zamówienia i naliczane w koszyku.'],
        ],
        [
            'en' => ['title' => 'Per-role forms', 'desc' => 'Different product scopes, columns, intros and default SKU lines per role.'],
            'pl' => ['title' => 'Formularze dla ról', 'desc' => 'Dla każdej roli inny zakres produktów, kolumny, tekst wstępny i domyślne linie SKU.'],
        ],
    ],
];
