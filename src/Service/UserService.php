<?php

namespace App\Service;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\UserRepository;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Doctrine\ORM\Exception\ORMException;
use Doctrine\DBAL\Exception as DBALException;

class UserService {
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly UserRepository $user_repository,
        private readonly ValidatorInterface $validator,
        private readonly UserPasswordHasherInterface $hash,

    )
    {}

    public function register(User $user, string $plainPassword ): array{
        if ($this->user_repository->findOneBy(["email" => $user->getEmail()])){
            return ["type"=>"danger", "message"=>"Le compte " . $user->getEmail() . "existe déja "];
        }
        $errors = $this->validator->validate($user);
        if(count($errors)>0){
            return ["type"=>"warning", "message"=> $errors[0]->getMessage()];
        }
        try{
            $user->setPassword($this->hash->hashPassword($user, $plainPassword));
            $user->setRoles(['ROLE_USER']);
            $this->em->persist($user);
            $this->em->flush();

        } catch (DBALException  $or) {
            return ["type"=>"danger", "message"=>"Enregistrement impossible"];

        }
        return ["type"=>"success", "message"=>"Le compte " .$user->getEmail() . "à été ajouté "];
    }

}
