<?php
declare(strict_types=1);

namespace DavyCraft648\Oceanite;

use AxolotlBucketLabs\Customies\Customies;
use DavyCraft648\Oceanite\item\OceaniteItems;
use pocketmine\crafting\ExactRecipeIngredient;
use pocketmine\crafting\ShapedRecipe;
use pocketmine\crafting\ShapelessRecipe;
use pocketmine\crafting\ShapelessRecipeType;
use pocketmine\item\VanillaItems;
use pocketmine\plugin\PluginBase;
use pocketmine\plugin\PluginException;
use pocketmine\resourcepacks\ZippedResourcePack;
use Symfony\Component\Filesystem\Path;

final class Main extends PluginBase{
	protected function onLoad() : void{
		$this->saveDefaultConfig();
		$this->saveResource("Oceanite V1.1.mcpack");

		$resourcePackManager = $this->getServer()->getResourcePackManager();
		$resourcePackManager->setResourceStack([
			...$resourcePackManager->getResourceStack(),
			new ZippedResourcePack(Path::join($this->getDataFolder(), "Oceanite V1.1.mcpack"))
		]);
		$resourcePackManager->setResourcePacksRequired(true);
	}

	protected function onEnable() : void{
		$customies = $this->getServer()->getPluginManager()->getPlugin("Customies");
		if(!$customies instanceof Customies){
			throw new PluginException("Oceanite requires the Customies plugin");
		}

		$items = $customies->getItems();
		OceaniteItems::register($items);
		if($this->getConfig()->get("register-recipes", true) !== true){
			return;
		}

		$oceaniteIngot = $items->get(OceaniteItems::INGOT);
		$this->getServer()->getCraftingManager()->registerShapedRecipe(new ShapedRecipe(
			[
				"CBC",
				"BAB",
				"CBC"
			],
			[
				"A" => new ExactRecipeIngredient(VanillaItems::HEART_OF_THE_SEA()),
				"B" => new ExactRecipeIngredient(VanillaItems::PRISMARINE_SHARD()),
				"C" => new ExactRecipeIngredient(VanillaItems::GOLD_INGOT())
			],
			[$oceaniteIngot]
		));

		foreach([
			[VanillaItems::DIAMOND_BOOTS(), OceaniteItems::BOOTS],
			[VanillaItems::DIAMOND_CHESTPLATE(), OceaniteItems::CHESTPLATE],
			[VanillaItems::DIAMOND_HELMET(), OceaniteItems::HELMET],
			[VanillaItems::DIAMOND_LEGGINGS(), OceaniteItems::LEGGINGS],
			[VanillaItems::DIAMOND_AXE(), OceaniteItems::AXE],
			[VanillaItems::DIAMOND_HOE(), OceaniteItems::HOE],
			[VanillaItems::DIAMOND_PICKAXE(), OceaniteItems::PICKAXE],
			[VanillaItems::DIAMOND_SHOVEL(), OceaniteItems::SHOVEL],
			[VanillaItems::DIAMOND_SWORD(), OceaniteItems::SWORD]
		] as [$diamondItem, $oceaniteIdentifier]){
			$this->getServer()->getCraftingManager()->registerShapelessRecipe(new ShapelessRecipe(
				[
					new ExactRecipeIngredient($diamondItem),
					new ExactRecipeIngredient($oceaniteIngot)
				],
				[$items->get($oceaniteIdentifier)],
				ShapelessRecipeType::CRAFTING()
			));
		}
	}
}
