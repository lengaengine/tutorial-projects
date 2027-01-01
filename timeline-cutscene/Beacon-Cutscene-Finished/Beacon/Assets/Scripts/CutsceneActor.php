<?php

declare(strict_types=1);

namespace Beacon\Game\Scripts;

use Lenga\Engine\Attributes\AddComponentMenu;
use Lenga\Engine\Core\Behaviour;
use Lenga\Engine\Core\Debug;
use Lenga\Engine\Core\ModelRenderer;

#[AddComponentMenu('Cutscene/Cutscene Actor')]
final class CutsceneActor extends Behaviour
{
    private ?ModelRenderer $model = null;

    public function awake(): void
    {
        $this->model = $this->gameObject->getComponent(ModelRenderer::class);
    }

    public function idle(): void
    {
        $this->playAnimation('Robot_Idle', true);
    }

    public function walk(): void
    {
        $this->playAnimation('Robot_Walking', true);
    }

    public function shakeHead(): void
    {
        $this->playAnimation('Robot_No', false);
    }

    public function punch(): void
    {
        $this->playAnimation('Robot_Punch', false);
    }

    public function thumbsUp(): void
    {
        $this->playAnimation('Robot_ThumbsUp', false);
    }

    private function playAnimation(string $name, bool $loop): void
    {
        if ($this->model === null) {
            return;
        }

        $index = array_search($name, $this->model->getAnimationNames(), true);

        if ($index === false) {
            Debug::warn("There is no animation named {$name}.");
            return;
        }

        if ($this->model->isPlaying() && $this->model->animationIndex === $index) {
            return;
        }

        $this->model->loop = $loop;
        $this->model->animationIndex = $index;
        $this->model->play();
    }
}
