<?php

namespace App\Controller;

use App\Entity\Employee;
use App\Repository\EmployeeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class VacationController extends AbstractController
{
    #[Route('/vacation', name: 'vacation_index', methods: ['GET'])]
    public function index(EmployeeRepository $employeeRepository): Response
    {
        $employees = $employeeRepository->findAll();

        return $this->render('vacation/index.html.twig', [
            'employees' => $employees,
        ]);
    }

    #[Route('/vacation/add', name: 'vacation_add_employee', methods: ['POST'])]
    public function addEmployee(Request $request, EntityManagerInterface $em): Response
    {
        $name = trim($request->request->getString('name'));

        if ($name !== '') {
            $employee = new Employee();
            $employee->setName($name);
            $em->persist($employee);
            $em->flush();
        }

        return $this->redirectToRoute('vacation_index');
    }

    #[Route('/vacation/{id}/give', name: 'vacation_give', methods: ['POST'])]
    public function giveVacation(Employee $employee, EntityManagerInterface $em): Response
    {
        $employee->giveVacation();
        $em->flush();

        return $this->redirectToRoute('vacation_index');
    }
}
