<?php
// helpers/card_helper.php

function card_rank(string $card): string
{
    // card like: AS, 10H, QD, JC
    $card = strtoupper(trim($card));
    // suit is last char
    $rank = substr($card, 0, -1);
    return $rank;
}

function card_suit(string $card): string
{
    $card = strtoupper(trim($card));
    return substr($card, -1);
}

function is_valid_card(string $card): bool
{
    $card = strtoupper(trim($card));
    if (strlen($card) < 2 || strlen($card) > 3) return false;

    $suit = card_suit($card);
    if (!in_array($suit, ['S','H','D','C'], true)) return false;

    $rank = card_rank($card);
    $validRanks = ['A','2','3','4','5','6','7','8','9','10','J','Q','K'];
    return in_array($rank, $validRanks, true);
}

function is_jack_card(string $card): bool
{
    return card_rank($card) === 'J';
}
