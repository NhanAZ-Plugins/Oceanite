<?php
declare(strict_types=1);

namespace DavyCraft648\Oceanite\item\tool;
use AxolotlBucketLabs\Customies\DiggerComponent;
use AxolotlBucketLabs\Customies\DiggerDestroySpeed;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ToolTier;

class OceaniteShovel extends \pocketmine\item\Shovel{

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
				"minecraft:concretePowder",
				"minecraft:mycelium",
				"minecraft:podzol",
				"minecraft:snow",
				"minecraft:clay"
			] as $block){
			$destroySpeeds[] = DiggerDestroySpeed::forBlock($block, 12);
		}
		$destroySpeeds[] = DiggerDestroySpeed::matchingQuery("q.any_tag('dirt', 'sand', 'gravel', 'grass', 'snow', 'dirt')", 12);
		return new DiggerComponent($destroySpeeds);
	}
}
