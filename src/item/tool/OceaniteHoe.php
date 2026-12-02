<?php
declare(strict_types=1);

namespace DavyCraft648\Oceanite\item\tool;
use AxolotlBucketLabs\Customies\DiggerComponent;
use AxolotlBucketLabs\Customies\DiggerDestroySpeed;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ToolTier;

class OceaniteHoe extends \pocketmine\item\Hoe{

	public function __construct(ItemIdentifier $identifier, string $name){
		parent::__construct($identifier, $name, ToolTier::DIAMOND());
	}

	public function getMaxDurability() : int{
		return 2031;
	}

	protected function getBaseMiningEfficiency() : float{
		return 12;
	}

	public function getDiggerComponent() : DiggerComponent{
		$destroySpeeds = [];
		foreach(
			[
				"minecraft:mangrove_leaves",
				"minecraft:moss_block",
				"minecraft:leaves",
				"minecraft:shroomlight",
				"minecraft:sponge",
				"minecraft:target",
				"minecraft:hay_block",
				"minecraft:leaves2",
				"minecraft:warped_wart_block",
				"minecraft:nether_wart_block",
				"minecraft:sculk",
				"minecraft:sculk_catalyst",
				"minecraft:sculk_shrieker",
				"minecraft:sculk_vein",
				"minecraft:sculk_sensor",
				"minecraft:dried_kelp_block"
			] as $block){
			$destroySpeeds[] = DiggerDestroySpeed::forBlock($block, 12);
		}
		return new DiggerComponent($destroySpeeds);
	}
}
