<?php

declare(strict_types=1);

namespace Beacon\Game\Scripts;

use Lenga\Engine\Attributes\AddComponentMenu;
use Lenga\Engine\Core\Behaviour;
use Lenga\Engine\Core\GameObject;
use Lenga\Engine\UI\Text;

#[AddComponentMenu('Cutscene/Beacon Cutscene')]
final class BeaconCutscene extends Behaviour
{
    public ?Text $subtitle = null;
    public ?GameObject $ada = null;
    public ?GameObject $bolt = null;

    public function showQuestion(): void
    {
        $this->show('Ada: Is the beacon ready?');
    }

    public function showAnswer(): void
    {
        $this->show('Bolt: It needs one more charge.');
    }

    public function clearSubtitle(): void
    {
        $this->show('');
    }

    public function handOver(): void
    {
        $this->clearSubtitle();
        $this->ada?->getComponent(CutsceneActor::class)?->idle();
        $this->bolt?->getComponent(CutsceneActor::class)?->idle();

        $controls = $this->ada?->getComponent(RobotControls::class);

        if ($controls instanceof RobotControls) {
            $controls->enabled = true;
        }
    }

    private function show(string $line): void
    {
        if ($this->subtitle !== null) {
            $this->subtitle->text = $line;
        }
    }
}
