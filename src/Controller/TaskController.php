<?php

namespace App\Controller;

use App\Entity\Task;
use App\Form\TaskType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TaskController extends AbstractController
{

    #[Route("/task/new", name: "app_task_new", methods: ["GET", "POST"])]
    public function new(Request $request, EntityManagerInterface $manager): Response
    {
        $task = new Task();
        $form = $this->createForm(TaskType::class, $task);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $task->setUser($this->getUser());
            $manager->persist($task);
            $manager->flush();

            return $this->redirectToRoute("app_index");
        }

        return $this->render('task/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route("/task/{id}/edit", name: "app_task_edit", methods: ["GET", "POST"])]
    public function edit(Request $request, Task $task, EntityManagerInterface $manager): Response
    {
        $form = $this->createForm(TaskType::class, $task);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $manager->persist($task);
            $manager->flush();

            return $this->redirectToRoute("app_index");
        }

        return $this->render('task/edit.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route("/task/{id}/delete", name: "app_task_delete", methods: ["POST"])]
    public function delete(Request $request, Task $task, EntityManagerInterface $manager): ?Response
    {
        if ($this->isCsrfTokenValid('delete-' . $task->getId(), $request->request->get('_token'))) {
            $manager->remove($task);
            $manager->flush();
        }

        return $this->redirectToRoute("app_index");
    }

    #[Route("/task/{id}/handle_change_status", name: "app_task_handle_change_status", methods: ["POST"])]
    public function handleChangeStatus(Task $task, EntityManagerInterface $manager): JsonResponse
    {
        if ($task->getStatus() === "IN_PROGRESS") {
            $task->setStatus("COMPLETED");
        } else {
            $task->setStatus("IN_PROGRESS");
        }

        $manager->persist($task);
        $manager->flush();

        return $this->json([
            "success" => true,
            "message" => "Task changed status successfully.",
        ]);
    }
}