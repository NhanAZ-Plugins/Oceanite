<?php
declare(strict_types=1);

namespace DavyCraft648\Oceanite\item\armor;

use pocketmine\entity\effect\EffectInstance;
use pocketmine\entity\effect\VanillaEffects;
use pocketmine\entity\Living;
use pocketmine\inventory\ArmorInventory;
use pocketmine\item\ArmorTypeInfo;
use pocketmine\item\ItemIdentifier;
use pocketmine\utils\TextFormat;

class OceaniteChestplate extends \pocketmine\item\Armor implements OceaniteArmor{
	public function __construct(ItemIdentifier $identifier, string $name = "Unknown"){
		parent::__construct($identifier, $name, new ArmorTypeInfo(9, 595, ArmorInventory::SLOT_CHEST, OceaniteArmor::TOUGHNESS_POINTS, true));
		$this->setLore([
			TextFormat::BLUE . "+" . OceaniteArmor::TOUGHNESS_POINTS . " Toughness",
			TextFormat::BLUE . "+" . OceaniteArmor::KNOCKBACK_RESISTANCE_POINTS . " Knockback Resistance"
		]);
	}

	public function onTickWorn(Living $entity) : bool{
		if($entity->isUnderwater()){
			$entity->getEffects()->add(new EffectInstance(VanillaEffects::RESISTANCE(), 40, 0, false));
		}
		$entity->getEffects()->remove(VanillaEffects::WITHER());
		return false;
	}
}
