<?php

namespace App\Value;

class TrafficIncident
{
    public string $highWay;
    public string $from;
    public string $to;
    public ?float $length; // in km
    public ?int $delay; // in minuten
    public array $events;

    public function __construct(string $highWay, string $from, string $to, ?float $length, ?int $delay, array $events = [])
    {
        $this->highWay = $highWay;
        $this->from = $from;
        $this->to = $to;
        $this->length = $length;
        $this->delay = $delay;
        $this->events = $events;
    }

    public static function fromApi(array $properties): self
    {
        $highWay = 'Onbekend';
        $from = $properties['from'] ?? '-';
        $to = $properties['to'] ?? '-';
        $length = isset($properties['length']) ? round($properties['length'] / 1000, 1) : null;
        $delay = isset($properties['delay']) ? round($properties['delay'] / 60) : null;
        $events = $properties['events'] ?? [];

        foreach ($properties['roadNumbers'] as $roadNumber) {
            if (str_starts_with($roadNumber, 'A')) {
                $highWay = $roadNumber;
                break;
            }
        }

        return new self($highWay, $from, $to, $length, $delay, $events);
    }
}
