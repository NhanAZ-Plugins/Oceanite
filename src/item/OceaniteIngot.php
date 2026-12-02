<?php
declare(strict_types=1);

namespace DavyCraft648\Oceanite\item;

use pocketmine\item\ItemIdentifier;

class OceaniteIngot extends \pocketmine\item\Item{
	public function __construct(ItemIdentifier $identifier, string $name = "Unknown"){
		parent::__construct($identifier, $name);
	}

	public function isFireProof() : bool{
		return true;
	}
}
