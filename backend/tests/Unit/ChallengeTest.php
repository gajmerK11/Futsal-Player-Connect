<?php
use App\Domain\Challenge;

test('a new challenge is open', function() {
    $challenge = new Challenge('Baneshwor FC');

    expect($challenge->isOpen())->toBeTrue();
});