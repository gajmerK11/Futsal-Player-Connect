<?php
namespace App\Domain;

class Challenge {
    private string $teamName;
    private ChallengeStatus $status = ChallengeStatus::Open;
    private ?string $acceptedBy = null;

    public function __construct(string $teamName)
    {
        $teamName = trim($teamName);
        if ($teamName === '') {
            throw new \InvalidArgumentException('Team name cannot be empty');
        }

        $this->teamName = $teamName;
    }

    private function cleanTeamName(string $teamName) {
        $teamName = trim($teamName);
        if ($teamName === '') {
            throw new \InvalidArgumentException('Team name cannot be empty');
        }
        return $teamName;
    }

    public function isOpen() {
        return $this->status === ChallengeStatus::Open;
    }

    public function getAcceptedBy() {
        return $this->acceptedBy;
    }

    public function getTeamName() {
        return $this->teamName;
    }

    public function accept(string $acceptedBy) {
        // This guard says "only an open challenge can be accepted."
        if (!$this->isOpen()) {
            throw new \DomainException('Challenge already accepted.');
        }

        $acceptedBy = trim($acceptedBy);
        if ($acceptedBy === '') {
            throw new \InvalidArgumentException('Team name cannot be empty');
        }

        $this->acceptedBy = $acceptedBy;
        $this->status = ChallengeStatus::Matched;
    }
}