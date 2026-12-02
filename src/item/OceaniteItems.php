<?php
declare(strict_types=1);

namespace DavyCraft648\Oceanite\item;

use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\ItemComponents;
use AxolotlBucketLabs\Customies\ItemDefinition;
use AxolotlBucketLabs\Customies\WearableSlot;
use AxolotlBucketLabs\Customies\registry\ItemRegistry;
use DavyCraft648\Oceanite\item\armor\OceaniteBoots;
use DavyCraft648\Oceanite\item\armor\OceaniteChestplate;
use DavyCraft648\Oceanite\item\armor\OceaniteHelmet;
use DavyCraft648\Oceanite\item\armor\OceaniteLeggings;
use DavyCraft648\Oceanite\item\tool\OceaniteAxe;
use DavyCraft648\Oceanite\item\tool\OceaniteHoe;
use DavyCraft648\Oceanite\item\tool\OceanitePickaxe;
use DavyCraft648\Oceanite\item\tool\OceaniteShovel;
use DavyCraft648\Oceanite\item\tool\OceaniteSword;
use pocketmine\nbt\NBT;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\FloatTag;
use pocketmine\nbt\tag\ListTag;
use pocketmine\nbt\tag\StringTag;
use pocketmine\inventory\CreativeCategory;
use pocketmine\item\ItemIdentifier;

final class OceaniteItems{
	public const INGOT = "oceanite:oceanite_ingot";
	public const BOOTS = "oceanite:oceanite_boots";
	public const CHESTPLATE = "oceanite:oceanite_chestplate";
	public const HELMET = "oceanite:oceanite_helmet";
	public const LEGGINGS = "oceanite:oceanite_leggings";
	public const AXE = "oceanite:oceanite_axe";
	public const HOE = "oceanite:oceanite_hoe";
	public const PICKAXE = "oceanite:oceanite_pickaxe";
	public const SHOVEL = "oceanite:oceanite_shovel";
	public const SWORD = "oceanite:oceanite_sword";

	public static function register(ItemRegistry $items) : void{
		$items->register(new ItemDefinition(
			identifier: self::INGOT,
			factory: static fn(int $typeId) : OceaniteIngot => new OceaniteIngot(new ItemIdentifier($typeId), "Oceanite Ingot"),
			components: ItemComponents::create()->icon("oceanite_ingot"),
			creativeInfo: new CreativeInventoryInfo(CreativeCategory::ITEMS)
		));
		$items->register(new ItemDefinition(
			identifier: self::BOOTS,
			factory: static fn(int $typeId) : OceaniteBoots => new OceaniteBoots(new ItemIdentifier($typeId), "Oceanite Boots"),
			components: static fn(OceaniteBoots $item) : ItemComponents => ItemComponents::create()
				->icon("oceanite_boots")
				->maxDurability($item->getMaxDurability())
				->wearable(WearableSlot::ARMOR_FEET, $item->getDefensePoints()),
			creativeInfo: new CreativeInventoryInfo(CreativeCategory::EQUIPMENT, "itemGroup.name.boots")
		));
		$items->register(new ItemDefinition(
			identifier: self::CHESTPLATE,
			factory: static fn(int $typeId) : OceaniteChestplate => new OceaniteChestplate(new ItemIdentifier($typeId), "Oceanite Chestplate"),
			components: static fn(OceaniteChestplate $item) : ItemComponents => ItemComponents::create()
				->icon("oceanite_chestplate")
				->maxDurability($item->getMaxDurability())
				->wearable(WearableSlot::ARMOR_CHEST, $item->getDefensePoints()),
			creativeInfo: new CreativeInventoryInfo(CreativeCategory::EQUIPMENT, "itemGroup.name.chestplate")
		));
		$items->register(new ItemDefinition(
			identifier: self::HELMET,
			factory: static fn(int $typeId) : OceaniteHelmet => new OceaniteHelmet(new ItemIdentifier($typeId), "Oceanite Helmet"),
			components: static fn(OceaniteHelmet $item) : ItemComponents => ItemComponents::create()
				->icon("oceanite_helmet")
				->maxDurability($item->getMaxDurability())
				->wearable(WearableSlot::ARMOR_HEAD, $item->getDefensePoints()),
			creativeInfo: new CreativeInventoryInfo(CreativeCategory::EQUIPMENT, "itemGroup.name.helmet")
		));
		$items->register(new ItemDefinition(
			identifier: self::LEGGINGS,
			factory: static fn(int $typeId) : OceaniteLeggings => new OceaniteLeggings(new ItemIdentifier($typeId), "Oceanite Leggings"),
			components: static fn(OceaniteLeggings $item) : ItemComponents => ItemComponents::create()
				->icon("oceanite_leggings")
				->maxDurability($item->getMaxDurability())
				->wearable(WearableSlot::ARMOR_LEGS, $item->getDefensePoints()),
			creativeInfo: new CreativeInventoryInfo(CreativeCategory::EQUIPMENT, "itemGroup.name.leggings")
		));
		$items->register(new ItemDefinition(
			identifier: self::AXE,
			factory: static fn(int $typeId) : OceaniteAxe => new OceaniteAxe(new ItemIdentifier($typeId), "Oceanite Axe"),
			components: static fn(OceaniteAxe $item) : ItemComponents => self::withToolMetadata(ItemComponents::create()
				->icon("oceanite_axe")
				->handEquipped()
				->maxDurability($item->getMaxDurability())
				->attackDamage($item->getAttackPoints())
				->digger($item->getDiggerComponent()), "axe", "minecraft:is_axe", $item->getEnchantability(), $item->getMiningEfficiency(true)),
			creativeInfo: new CreativeInventoryInfo(CreativeCategory::EQUIPMENT, "itemGroup.name.axe")
		));
		$items->register(new ItemDefinition(
			identifier: self::HOE,
			factory: static fn(int $typeId) : OceaniteHoe => new OceaniteHoe(new ItemIdentifier($typeId), "Oceanite Hoe"),
			components: static fn(OceaniteHoe $item) : ItemComponents => self::withToolMetadata(ItemComponents::create()
				->icon("oceanite_hoe")
				->handEquipped()
				->maxDurability($item->getMaxDurability())
				->attackDamage($item->getAttackPoints())
				->digger($item->getDiggerComponent()), "hoe", "minecraft:is_hoe", $item->getEnchantability()),
			creativeInfo: new CreativeInventoryInfo(CreativeCategory::EQUIPMENT, "itemGroup.name.hoe")
		));
		$items->register(new ItemDefinition(
			identifier: self::PICKAXE,
			factory: static fn(int $typeId) : OceanitePickaxe => new OceanitePickaxe(new ItemIdentifier($typeId), "Oceanite Pickaxe"),
			components: static fn(OceanitePickaxe $item) : ItemComponents => self::withToolMetadata(ItemComponents::create()
				->icon("oceanite_pickaxe")
				->handEquipped()
				->maxDurability($item->getMaxDurability())
				->attackDamage($item->getAttackPoints())
				->digger($item->getDiggerComponent()), "pickaxe", "minecraft:is_pickaxe", $item->getEnchantability(), $item->getMiningEfficiency(true)),
			creativeInfo: new CreativeInventoryInfo(CreativeCategory::EQUIPMENT, "itemGroup.name.pickaxe")
		));
		$items->register(new ItemDefinition(
			identifier: self::SHOVEL,
			factory: static fn(int $typeId) : OceaniteShovel => new OceaniteShovel(new ItemIdentifier($typeId), "Oceanite Shovel"),
			components: static fn(OceaniteShovel $item) : ItemComponents => self::withToolMetadata(ItemComponents::create()
				->icon("oceanite_shovel")
				->handEquipped()
				->maxDurability($item->getMaxDurability())
				->attackDamage($item->getAttackPoints())
				->digger($item->getDiggerComponent()), "shovel", "minecraft:is_shovel", $item->getEnchantability(), $item->getMiningEfficiency(true)),
			creativeInfo: new CreativeInventoryInfo(CreativeCategory::EQUIPMENT, "itemGroup.name.shovel")
		));
		$items->register(new ItemDefinition(
			identifier: self::SWORD,
			factory: static fn(int $typeId) : OceaniteSword => new OceaniteSword(new ItemIdentifier($typeId), "Oceanite Sword"),
			components: static fn(OceaniteSword $item) : ItemComponents => self::withToolMetadata(ItemComponents::create()
				->icon("oceanite_sword")
				->handEquipped()
				->maxDurability($item->getMaxDurability())
				->attackDamage($item->getAttackPoints())
				->digger($item->getDiggerComponent()), "sword", "minecraft:is_sword", $item->getEnchantability()),
			creativeInfo: new CreativeInventoryInfo(CreativeCategory::EQUIPMENT, "itemGroup.name.sword")
		));
	}

	private static function withToolMetadata(ItemComponents $components, string $enchantableSlot, string $toolTag, int $enchantability, ?float $miningSpeed = null) : ItemComponents{
		$tags = new ListTag([
			new StringTag("minecraft:is_tool"),
			new StringTag($toolTag)
		], NBT::TAG_String);

		$components = $components
			->itemProperty("enchantable_slot", new StringTag($enchantableSlot))
			->itemProperty("enchantable_value", new ByteTag($enchantability))
			->itemProperty("item_tags", $tags)
			->component("minecraft:enchantable", CompoundTag::create()
				->setString("slot", $enchantableSlot)
				->setByte("value", $enchantability))
			->component("minecraft:tags", CompoundTag::create()
				->setTag("tags", $tags));

		if($miningSpeed !== null){
			$components = $components->itemProperty("mining_speed", new FloatTag($miningSpeed));
		}

		return $components;
	}
}
