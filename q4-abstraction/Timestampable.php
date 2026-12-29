<?php
declare(strict_types=1);

/*
 * Name: Michelle Dzidzor Borlor-Boatrie
 * Student ID: 22494970
 * Question: Question 4 - Abstraction (Trait)
 */

trait Timestampable {
    public function getFormattedTimestamp(): string {
        return date('Y-m-d H:i:s');
    }
}
