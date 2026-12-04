<?php
declare(strict_types=1);

namespace DavyCraft648\Oceanite\item\tool;
use AxolotlBucketLabs\Customies\Item\DiggerComponent;
use AxolotlBucketLabs\Customies\Item\DiggerDestroySpeed;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ToolTier;

class OceaniteSword extends \pocketmine\item\Sword{

	public function __construct(ItemIdentifier $identifier, string $name){
		parent::__construct($identifier, $name, ToolTier::NETHERITE());
	}

	public function getMaxDurability() : int{
		return 2033;
	}

	protected function getBaseMiningEfficiency() : float{
		return 11;
	}

	public function getAttackPoints() : int{
		return $this->tier->getBaseAttackPoints() + 1;
	}

	public function getEnchantability() : int{
		return $this->tier->getEnchantability() + 1;
	}

	public function getDiggerComponent() : DiggerComponent{
		$destroySpeeds = [];
		foreach(
			[
				"minecraft:web",
				"minecraft:bamboo",
				"minecraft:melon_block",
				"minecraft:pumpkin",
				"minecraft:cocoa",
				"minecraft:lit_pumpkin",
				"minecraft:leaves",
				"minecraft:vine",
				"minecraft:hay_block"
			] as $block){
			$destroySpeeds[] = DiggerDestroySpeed::forBlock($block, match($block){
				"minecraft:web" => 15,
				"minecraft:bamboo" => 35,
				default => 1
			});
		}
		return new DiggerComponent($destroySpeeds);
	}
}
