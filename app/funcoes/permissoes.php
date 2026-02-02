<?php
declare(strict_types=1);

/**
 * Sistema de Permissões - Funções para controle de acesso por perfil
 * 
 * NOTA: Este arquivo depende das funções definidas em autenticacao.php
 * Certifique-se de incluir autenticacao.php antes deste arquivo
 */

// Inclui as funções de autenticação (apenas uma vez)
require_once __DIR__ . '/autenticacao.php';

/**
 * Verifica se o usuário tem um perfil específico
 * 
 * @param string $perfil Perfil requerido (ex: 'admin', 'professor', 'aluno')
 * @return bool True se o usuário tiver o perfil, false caso contrário
 */
if (!function_exists('tem_perfil')) {
    function tem_perfil(string $perfil): bool 
    {
        $usuario = usuario();
        return $usuario !== null && $usuario['perfil'] === $perfil;
    }
}

/**
 * Exige um perfil específico para acessar a página
 * 
 * @param string $perfil Perfil requerido
 */
if (!function_exists('exigir_perfil')) {
    function exigir_perfil(string $perfil): void 
    {
        exigir_login();
        
        if (!tem_perfil($perfil)) {
            $_SESSION['erro'] = "Acesso negado. Permissão insuficiente.";
            header("Location: index.php?r=home");
            exit;
        }
    }
}

/**
 * Verifica se o usuário tem qualquer um dos perfis fornecidos
 * 
 * @param array $perfis Lista de perfis permitidos
 * @return bool True se o usuário tiver algum dos perfis
 */
if (!function_exists('tem_qualquer_perfil')) {
    function tem_qualquer_perfil(array $perfis): bool 
    {
        $usuario = usuario();
        if (!$usuario) {
            return false;
        }
        return in_array($usuario['perfil'], $perfis, true);
    }
}

/**
 * Exige que o usuário tenha qualquer um dos perfis fornecidos
 * 
 * @param array $perfis Lista de perfis permitidos
 */
if (!function_exists('exigir_qualquer_perfil')) {
    function exigir_qualquer_perfil(array $perfis): void 
    {
        exigir_login();
        
        if (!tem_qualquer_perfil($perfis)) {
            $_SESSION['erro'] = "Acesso negado. Permissão insuficiente.";
            header("Location: index.php?r=home");
            exit;
        }
    }
}

/**
 * Verifica se o usuário é administrador
 * 
 * @return bool True se for administrador
 */
if (!function_exists('eh_admin')) {
    function eh_admin(): bool 
    {
        return tem_perfil('admin');
    }
}

/**
 * Exige que o usuário seja administrador
 */
if (!function_exists('exigir_admin')) {
    function exigir_admin(): void 
    {
        exigir_perfil('admin');
    }
}

/**
 * Verifica se o usuário é professor
 * 
 * @return bool True se for professor
 */
if (!function_exists('eh_professor')) {
    function eh_professor(): bool 
    {
        return tem_perfil('professor');
    }
}

/**
 * Exige que o usuário seja professor
 */
if (!function_exists('exigir_professor')) {
    function exigir_professor(): void 
    {
        exigir_perfil('professor');
    }
}

/**
 * Verifica se o usuário é aluno
 * 
 * @return bool True se for aluno
 */
if (!function_exists('eh_aluno')) {
    function eh_aluno(): bool 
    {
        return tem_perfil('aluno');
    }
}

/**
 * Exige que o usuário seja aluno
 */
if (!function_exists('exigir_aluno')) {
    function exigir_aluno(): void 
    {
        exigir_perfil('aluno');
    }
}

/**
 * Verifica se o usuário pode gerenciar reservas
 * (Admin e professores podem gerenciar)
 * 
 * @return bool True se pode gerenciar reservas
 */
if (!function_exists('pode_gerenciar_reservas')) {
    function pode_gerenciar_reservas(): bool 
    {
        return tem_qualquer_perfil(['admin', 'professor']);
    }
}

/**
 * Exige permissão para gerenciar reservas
 */
if (!function_exists('exigir_gerenciar_reservas')) {
    function exigir_gerenciar_reservas(): void 
    {
        exigir_qualquer_perfil(['admin', 'professor']);
    }
}