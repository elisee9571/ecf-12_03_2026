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
        $status = $request->query->get("status");
        $q = $request->query->get("q");

        $page = $request->query->get("page");
        $size = $request->query->get("size");

        $tasks = $this->getUser()->getTasks();
        $result = null;

        if ($status) {
            $tasks = $taskRepository->findBy([
                "user" => $this->getUser(),
                "status" => strtoupper($status)
            ]);
        }

        if ($q) {
            $tasks = $taskRepository->findByTitle(
                $this->getUser(),
                $q
            );
        }

        if ($page && $size) {
            $result = $taskRepository->findPaginate($this->getUser(), (int)$page, (int)$size);
        }

        return $this->render('index.html.twig', [
            'tasks' => $result ? $result['tasks'] : $tasks,
            'count' => $result ? $result['count'] : count($tasks),
        ]);
    }
}