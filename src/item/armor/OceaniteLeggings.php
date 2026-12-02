<?php
declare(strict_types=1);

namespace DavyCraft648\Oceanite\item\armor;

use pocketmine\entity\effect\VanillaEffects;
use pocketmine\entity\Living;
use pocketmine\inventory\ArmorInventory;
use pocketmine\item\ArmorTypeInfo;
use pocketmine\item\ItemIdentifier;

class OceaniteLeggings extends \pocketmine\item\Armor implements OceaniteArmor{
	public function __construct(ItemIdentifier $identifier, string $name = "Unknown"){
		parent::__construct($identifier, $name, new ArmorTypeInfo(7, 557, ArmorInventory::SLOT_LEGS, 3, true));
	}

	public function onTickWorn(Living $entity) : bool{
		if($entity->isUnderwater()){
			$entity->getEffects()->remove(VanillaEffects::MINING_FATIGUE());
		}
		$entity->getEffects()->remove(VanillaEffects::DARKNESS());
		return false;
	}
}
