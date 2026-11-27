<?php

/* Police sous LibreOffice: DejaVu Sans 16, interlignes 2
 * Remplacer les espaces par des / pour séparer les mots (ou 3 espaces).
 */

function table()
{
	$cars = '✀✠✓✗❇❍❄✈❤❉❖✦✆✞❏✉✍✎✡✳✰❀✇❦➢➪➿✋✾';
	//echo mb_strlen($cars)."\n";
	$t = [];
	for($i = -1; ++$i < 26;)
	{
		$t[chr(ord('a') + $i)] =
		$t[chr(ord('A') + $i)] =
		mb_substr($cars, $i, 1);
	}
	return $t;
}

function encoder($message, $decoder = false)
{
	$r = '';
	$t = table();
	if($decoder)
		$t = array_flip($t);
	for($i = -1; ++$i < mb_strlen($message);)
	{
		$c = mb_substr($message, $i, 1);
		$r .= isset($t[$c]) ? $t[$c] : $c;
	}
	return $r;
}

function decoder($message) { return encoder($message, true); }

echo ($argv[1] == '-d' ? decoder($argv[2]) : encoder($argv[1]))."\n";

?>
