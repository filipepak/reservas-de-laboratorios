<?php
declare(strict_types=1);

/**
 * Sistema de Autenticação - Funções básicas de login/sessão
 */

/**
 * Verifica se existe um usuário autenticado na sessão
 * 
 * @return bool True se o usuário estiver logado, false caso contrário
 */
if (!function_exists('usuario_logado')) {
    function usuario_logado(): bool 
    {
        // Inicia a sessão se não estiver ativa
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        return !empty($_SESSION['usuario_id']);
    }
}

/**
 * Exige que o usuário esteja autenticado
 * Redireciona para a página de login se não estiver logado
 */
if (!function_exists('exigir_login')) {
    function exigir_login(): void 
    {
        if (!usuario_logado()) {
            // Armazena a página atual para redirecionar após login
            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                $_SESSION['url_retorno'] = $_SERVER['REQUEST_URI'];
            }
            
            header("Location: index.php?r=autenticacao/entrar");
            exit;
        }
    }
}

/**
 * Retorna os dados do usuário autenticado
 * 
 * @return array|null Array com dados do usuário ou null se não estiver logado
 */
if (!function_exists('usuario')) {
    function usuario(): ?array 
    {
        if (!usuario_logado()) {
            return null;
        }

        return [
            'id'     => (int)($_SESSION['usuario_id'] ?? 0),
            'nome'   => (string)($_SESSION['usuario_nome'] ?? ''),
            'email'  => (string)($_SESSION['usuario_email'] ?? ''),
            'perfil' => (string)($_SESSION['usuario_perfil'] ?? ''),
        ];
    }
}

/**
 * Realiza o logout do sistema
 * Destrói completamente a sessão e os cookies
 */
if (!function_exists('sair_sistema')) {
    function sair_sistema(): void 
    {
        // Inicia a sessão se não estiver ativa
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Limpa todas as variáveis de sessão
        $_SESSION = [];

        // Destrói o cookie da sessão
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(), 
                '', 
                time() - 42000,
                $params['path'], 
                $params['domain'], 
                $params['secure'], 
                $params['httponly']
            );
        }

        // Destrói a sessão
        session_destroy();

        // Headers para prevenir cache
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");

        // Redireciona para login
        header("Location: index.php?r=autenticacao/entrar");
        exit;
    }
}