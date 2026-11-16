<?php

declare(strict_types=1);

namespace Maidem\Stacktree\Service;

use Maidem\Stacktree\Domain\Model\Node;

/**
 * Turns the flat node list into a nested tree.
 * Nodes whose parent is missing (hidden, deleted, other folder) become roots;
 * nodes caught in a parent cycle are hung on the top level, so nothing vanishes.
 */
final class TreeBuilder
{
    /**
     * @param iterable<Node> $nodes
     * @return list<array{node: Node, children: list<mixed>}>
     */
    public function build(iterable $nodes): array
    {
        // only persisted nodes can sit in the tree
        $byUid = [];
        foreach ($nodes as $node) {
            $uid = $node->getUid();
            if ($uid !== null) {
                $byUid[$uid] = $node;
            }
        }
        $children = [];
        foreach ($byUid as $uid => $node) {
            $parent = $node->getParent();
            $children[isset($byUid[$parent]) && $parent !== $uid ? $parent : 0][] = $uid;
        }

        $seen = [];
        $attach = function (int $parent) use (&$attach, &$seen, $children, $byUid): array {
            $branch = [];
            foreach ($children[$parent] ?? [] as $uid) {
                if (isset($seen[$uid])) {
                    continue;
                }
                $seen[$uid] = true;
                $branch[] = ['node' => $byUid[$uid], 'children' => $attach($uid)];
            }
            return $branch;
        };

        $tree = $attach(0);
        foreach ($byUid as $uid => $node) {
            if (!isset($seen[$uid])) {
                $seen[$uid] = true;
                $tree[] = ['node' => $node, 'children' => $attach($uid)];
            }
        }
        return $tree;
    }
}
