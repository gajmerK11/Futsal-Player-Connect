<?php
namespace App\Domain;

class Challenge {
    private string $teamName;
    private ChallengeStatus $status = ChallengeStatus::Open;
    private ?string $acceptedBy = null;

    public function __construct(string $teamName)
    {
        $this->teamName = $teamName;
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
        if ($this->status === ChallengeStatus::Matched) {
            throw new \DomainException('Challenge already accepted.');
        }
        $this->acceptedBy = $acceptedBy;
        $this->status = ChallengeStatus::Matched;
    }
}