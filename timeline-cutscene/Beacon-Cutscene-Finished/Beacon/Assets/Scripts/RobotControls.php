<?php

declare(strict_types=1);

namespace Beacon\Game\Scripts;

use Lenga\Engine\Attributes\AddComponentMenu;
use Lenga\Engine\Core\Behaviour;
use Lenga\Engine\Core\Input;
use Lenga\Engine\Core\Time;
use Lenga\Engine\Core\Vector3;

#[AddComponentMenu('Cutscene/Robot Controls')]
final class RobotControls extends Behaviour
{
    public float $speed = 1.05;

    private ?CutsceneActor $actor = null;

    public function onEnable(): void
    {
        $this->actor = $this->gameObject->getComponent(CutsceneActor::class);
    }

    public function update(): void
    {
        $x = Input::getAxisRaw('Horizontal');
        $z = Input::getAxisRaw('Vertical');
        $length = hypot($x, $z);

        if ($length < 0.1) {
            $this->actor?->idle();
            return;
        }

        $step = $this->speed * Time::deltaTime() / $length;
        $position = $this->transform->localPosition;

        // Keep Ada on the steps, in front of the beacon.
        $this->transform->localPosition = new Vector3(
            max(-1.0, min(1.0, $position->x + $x * $step)),
            $position->y,
            max(1.7, min(8.0, $position->z + $z * $step)),
        );
        $this->transform->localEulerAngles = new Vector3(0.0, rad2deg(atan2($x, $z)), 0.0);
        $this->actor?->walk();
    }
}
