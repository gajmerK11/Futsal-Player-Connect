<?php

namespace App\Domain;

enum ChallengeStatus {
    case Open;
    case Matched;
}