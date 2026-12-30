<?php
use App\Domain\Challenge;

test('a new challenge is open', function() {
    $challenge = new Challenge('Baneshwor FC');

    expect($challenge->getTeamName())->toBe('Baneshwor FC');
    expect($challenge->isOpen())->toBeTrue();
});

test('another team can accept an open challenge', function() {
    $challenge = new Challenge('Baneshwor FC');

    $challenge->accept('Koteshwor FC');

    expect($challenge->getAcceptedBy())->toBe('Koteshwor FC');
    expect($challenge->isOpen())->toBeFalse();
});

test('an accepted challenge cannot be accepted again', function() {
    $challenge = new Challenge('Baneshwor FC');
    $challenge->accept('Koteshwor FC');

    expect(fn () => $challenge->accept('Kalanki FC'))->toThrow(DomainException::class);
    expect($challenge->getAcceptedBy())->toBe('Koteshwor FC');
});
