<?php

namespace HBM\BootstrapFormBundle\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ContentPlainType extends AbstractType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
          'disabled' => true,
          'required' => false,
          'mapped'   => false,
          'compound' => false,
          'label'    => false,
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'hbm_content_plain';
    }
}
