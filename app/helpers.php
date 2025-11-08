<?php

if (! function_exists('format_ariary')) {
    /**
     * Formate un montant numérique en devise Ariary.
     * Utilise le séparateur de milliers espace et la virgule pour les décimales (standard français/malgache).
     *
     * @param float $amount Le montant à formater.
     * @param int $decimals Le nombre de décimales à afficher.
     * @return string
     */
    function format_ariary(float $amount, int $decimals = 2): string
    {
        // Utilise number_format avec le séparateur de milliers (espace) et le séparateur décimal (virgule)
        $formattedAmount = number_format($amount, $decimals, ',', ' ');
        
        // Ajoute le symbole de la devise Ariary (Ar) après le montant
        return $formattedAmount . ' Ar';
    }
}