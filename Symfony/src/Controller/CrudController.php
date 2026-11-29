<?php

namespace App\Controller;

use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

abstract class CrudController extends AbstractController
{
    protected function listing(Request $request, ServiceEntityRepository $repository, array $view): Response
    {
        $meta = $repository->getClassMetadata();
        $filters = array_merge(
            $meta->getFieldNames(),
            array_filter($meta->getAssociationNames(), fn ($name) => $meta->isSingleValuedAssociation($name))
        );
        $qb = $repository->createQueryBuilder('e');

        foreach ($filters as $field) {
            $value = trim($request->query->getString($field));
            if ($value === '') {
                continue;
            }
            if ($meta->hasAssociation($field)) {
                $qb->andWhere("IDENTITY(e.$field) = :$field")->setParameter($field, $value);
            } elseif ($field === 'id') {
                $qb->andWhere('e.id = :id')->setParameter('id', $value);
            } else {
                $qb->andWhere("e.$field LIKE :$field")->setParameter($field, "%$value%");
            }
        }

        $perPage = min(max($request->query->getInt('itemsPerPage', 10), 1), 100);
        $page = max($request->query->getInt('page', 1), 1);
        $qb->setFirstResult(($page - 1) * $perPage)->setMaxResults($perPage);
        $items = new Paginator($qb);

        return $this->render('crud/index.html.twig', $view + [
            'items' => $items,
            'filters' => $filters,
            'perPage' => $perPage,
            'page' => $page,
            'pages' => max((int) ceil(count($items) / $perPage), 1),
        ]);
    }
}
