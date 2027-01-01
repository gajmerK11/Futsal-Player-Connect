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

test('a blank team name cannot accept, and the challenge stays open', function(string $blank) {
    $challenge = new Challenge('Baneshwor FC');

    expect(fn () => $challenge->accept($blank))->toThrow(InvalidArgumentException::class);
    expect($challenge->isOpen())->toBeTrue();
    expect($challenge->getAcceptedBy())->toBeNull();
})->with(['', '   ']);

test('spaces around the accepting team name are removed', function() {
    $challenge = new Challenge('Baneshwor FC');

    $challenge->accept('  Koteshwor FC  ');

    expect($challenge->getAcceptedBy())->toBe('Koteshwor FC');
});

test('spaces around the team name are removed', function() {
    $challenge = new Challenge('  Baneshwor FC  ');

    expect($challenge->getTeamName())->toBe('Baneshwor FC');
});

test('a challenge cannot be posted with an empty team name', function() {
    expect(fn () => new Challenge(''))->toThrow(InvalidArgumentException::class);
});

test('a challenge cannot be posted with a spaces-only team name', function() {
    expect(fn () => new Challenge('   '))->toThrow(InvalidArgumentException::class);
});
