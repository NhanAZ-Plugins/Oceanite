<?php
declare(strict_types=1);

namespace DavyCraft648\Oceanite\item\tool;
use AxolotlBucketLabs\Customies\Item\DiggerComponent;
use AxolotlBucketLabs\Customies\Item\DiggerDestroySpeed;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ToolTier;
use pocketmine\utils\TextFormat;

class OceaniteHoe extends \pocketmine\item\Hoe{

	public function __construct(ItemIdentifier $identifier, string $name){
		parent::__construct($identifier, $name, ToolTier::NETHERITE());
		$this->setLore([TextFormat::RESET . TextFormat::BLUE . "Farming" . TextFormat::RESET]);
	}

	public function getMaxDurability() : int{
		return 2033;
	}

	protected function getBaseMiningEfficiency() : float{
		return 10;
	}

	public function getAttackPoints() : int{
		return 7;
	}

	public function getEnchantability() : int{
		return $this->tier->getEnchantability() + 1;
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
			$destroySpeeds[] = DiggerDestroySpeed::forBlock($block, 10);
		}
		return new DiggerComponent($destroySpeeds);
	}
}
