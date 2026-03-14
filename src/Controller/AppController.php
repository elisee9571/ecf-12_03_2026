<?php

namespace App\Controller;

use App\Repository\TaskRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AppController extends AbstractController
{

    #[Route('/', name: 'app_index', methods: ['GET'])]
    public function index(Request $request, TaskRepository $taskRepository): Response
    {
        $page = (int)$request->query->get('page', 1);
        $size = (int)$request->query->get('size', 10);
        $q = $request->query->get("q");
        $status = $request->query->get("status");

        if ($status === 'all') $status = null;

        $result = $taskRepository->findPaginate(
            $this->getUser(),
            $page,
            $size,
            $q,
            strtoupper($status)
        );

        $tasks = $result['tasks'];
        $count = $result['count'];

        return $this->render('index.html.twig', [
            'tasks' => $tasks,
            'count' => $count,
        ]);
    }
}