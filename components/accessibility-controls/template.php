<?php

/**
 * @var MapasCulturais\App $app
 * @var MapasCulturais\Themes\BaseV2\Theme $this
 */

use MapasCulturais\i;

$iconEnabled = \Accessibility\Plugin::isIconEnabled();

$this->import('
 mc-icon
 ')
?>

<div class="accessibility-controls">
    <li class="accessibility-controls__controls-toogle">
        <a @click="toggleControls" href="javascript:void(0);" class="mc-header-menu--item home">
            <?php if ($iconEnabled): ?>
                <span class="icon"> <mc-icon name="access_accessibility"></mc-icon> </span>
            <?php endif; ?>
            <p class="label"> <?php i::_e('Acessibilidade') ?> </p>
        </a>
    </li>
</div>