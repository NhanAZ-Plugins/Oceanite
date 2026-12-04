<?php
declare(strict_types=1);

namespace DavyCraft648\Oceanite\item\tool;
use AxolotlBucketLabs\Customies\Item\DiggerComponent;
use AxolotlBucketLabs\Customies\Item\DiggerDestroySpeed;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ToolTier;
use pocketmine\utils\TextFormat;

class OceaniteShovel extends \pocketmine\item\Shovel{

	public function __construct(ItemIdentifier $identifier, string $name){
		parent::__construct($identifier, $name, ToolTier::NETHERITE());
		$this->setLore([TextFormat::RESET . TextFormat::BLUE . "+10 Dig Efficiency" . TextFormat::RESET]);
	}

	public function getMaxDurability() : int{
		return 2033;
	}

	protected function getBaseMiningEfficiency() : float{
		return 10;
	}

	public function getBlockToolHarvestLevel() : int{
		return $this->tier->getHarvestLevel() + 1;
	}

	public function getAttackPoints() : int{
		return $this->tier->getBaseAttackPoints() - 2;
	}

	public function getEnchantability() : int{
		return $this->tier->getEnchantability() + 1;
	}

	public function getDiggerComponent() : DiggerComponent{
		$destroySpeeds = [];
		foreach(
			[
				"minecraft:concretePowder",
				"minecraft:mycelium",
				"minecraft:podzol",
				"minecraft:snow",
				"minecraft:clay"
			] as $block){
			$destroySpeeds[] = DiggerDestroySpeed::forBlock($block, 10);
		}
		$destroySpeeds[] = DiggerDestroySpeed::matchingTags([
			"dirt",
			"sand",
			"gravel",
			"grass",
			"snow"
		], 10);
		return new DiggerComponent($destroySpeeds);
	}
}
