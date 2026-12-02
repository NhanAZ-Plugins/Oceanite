<?php
declare(strict_types=1);

namespace DavyCraft648\Oceanite\item\armor;

use pocketmine\entity\Living;

interface OceaniteArmor{
	public const TOUGHNESS_POINTS = 5;
	public const KNOCKBACK_RESISTANCE_POINTS = 2;
	public const KNOCKBACK_RESISTANCE = self::KNOCKBACK_RESISTANCE_POINTS / 10;

	public function onTickWorn(Living $entity) : bool;
}
