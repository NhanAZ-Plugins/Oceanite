<?php
declare(strict_types=1);

namespace DavyCraft648\Oceanite\item\armor;

use pocketmine\entity\Living;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\Listener;
use function max;
use function min;

final class OceaniteArmorBehavior implements Listener{
	/**
	 * @priority HIGHEST
	 */
	public function onEntityDamage(EntityDamageEvent $event) : void{
		$entity = $event->getEntity();
		if(!$entity instanceof Living){
			return;
		}

		$oceanitePieces = 0;
		foreach($entity->getArmorInventory()->getContents() as $item){
			if($item instanceof OceaniteArmor){
				++$oceanitePieces;
			}
		}
		if($oceanitePieces === 0){
			return;
		}

		if($event->canBeReducedByArmor() && $event->isApplicable(EntityDamageEvent::MODIFIER_ARMOR)){
			$damageBeforeArmor = max(0.0,
				$event->getBaseDamage() +
				$event->getModifier(EntityDamageEvent::MODIFIER_PREVIOUS_DAMAGE_COOLDOWN) +
				$event->getModifier(EntityDamageEvent::MODIFIER_STRENGTH) +
				$event->getModifier(EntityDamageEvent::MODIFIER_WEAKNESS) +
				$event->getModifier(EntityDamageEvent::MODIFIER_CRITICAL)
			);
			if($damageBeforeArmor > 0){
				$armorPoints = $entity->getArmorPoints();
				$toughness = $oceanitePieces * OceaniteArmor::TOUGHNESS_POINTS;
				$effectiveArmor = max(
					$armorPoints * 0.2,
					$armorPoints - $damageBeforeArmor / (2 + $toughness / 4)
				);
				$event->setModifier(
					-$damageBeforeArmor * 0.04 * $effectiveArmor,
					EntityDamageEvent::MODIFIER_ARMOR
				);
			}
		}

		if($event instanceof EntityDamageByEntityEvent){
			$resistance = min(1.0, $oceanitePieces * OceaniteArmor::KNOCKBACK_RESISTANCE);
			$event->setKnockBack($event->getKnockBack() * (1 - $resistance));
		}
	}
}
