<?php
declare(strict_types=1);

function getTable(int $cols = 10, int $rows = 10, string $color = '#ffff00'): int
{
	static $count = 0;
	$count++;

	echo "<table>\n";
	for ($r = 1; $r <= $rows; $r++) {
		echo "\t<tr>\n";
		for ($c = 1; $c <= $cols; $c++) {
			$val = $r * $c;
			if ($r === 1 || $c === 1) {
				echo "\t\t<th style='background-color: " . htmlspecialchars($color, ENT_QUOTES, 'UTF-8') . "; font-weight: bold;'>$val</th>\n";
			} else {
				echo "\t\t<td>$val</td>\n";
			}
		}
		echo "\t</tr>\n";
	}
	echo "</table>\n";

	return $count;
}

function getMenu(array $menu, bool $vertical = true): void
{
	$class = $vertical ? 'menu' : 'menu horizontal';
	echo "<ul class=\"$class\">\n";
	foreach ($menu as $item) {
		$link = htmlspecialchars($item['link'], ENT_QUOTES, 'UTF-8');
		$href = htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8');
		echo "\t<li><a href='$href'>$link</a></li>\n";
	}
	echo "</ul>\n";
}

