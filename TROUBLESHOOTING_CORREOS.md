# 🐛 Solución de Problemas - Sistema de Correos

## Problema: Jobs Fallidos por Timeout SMTP

### 🔍 Síntoma
Los correos fallan con el error:
```
Expected response code "250" but got code "421", with message "421 Timeout - closing connection"
```

### 🎯 Causa Raíz
El **queue worker** mantiene una conexión SMTP abierta, pero MailPit (o cualquier servidor SMTP) cierra la conexión después de un período de inactividad. Cuando el worker intenta enviar el siguiente correo, la conexión ya está cerrada.

### ✅ Soluciones Implementadas

#### 1. Mejoras en el Job (SendMettingDocumentSignatureEmail)

**Cambios realizados:**
- ✅ Incrementado `$tries` de 3 a 5 intentos
- ✅ Implementado `backoff()` con reintentos progresivos: 10s, 30s, 60s
- ✅ Agregado `shouldRetry()` para reintentar solo errores de transporte SMTP

**Código:**
```php
public int $tries = 5;

public function backoff(): array
{
    return [10, 30, 60]; // 10s, 30s, 60s
}

public function shouldRetry(\Throwable $exception): bool
{
    return $exception instanceof \Symfony\Component\Mailer\Exception\TransportException;
}
```

#### 2. Reiniciar Queue Worker Periódicamente

**En desarrollo (Laravel Herd):**
```bash
# Detener el worker actual
php artisan queue:restart

# Iniciar nuevo worker
php artisan queue:work --tries=5 --timeout=90
```

**En producción (con Supervisor):**
Configurar Supervisor para reiniciar el worker automáticamente cada cierto tiempo.

### 🔧 Comandos Útiles

#### Ver trabajos fallidos:
```bash
php artisan queue:failed
```

#### Ver detalle de error específico:
```bash
php artisan tinker --execute="echo DB::table('failed_jobs')->orderBy('failed_at', 'desc')->first()->exception;"
```

#### Reintentar trabajos fallidos:
```bash
# Reintentar todos
php artisan queue:retry all

# Reintentar uno específico
php artisan queue:retry {uuid}
```

#### Limpiar trabajos fallidos:
```bash
php artisan queue:flush
```

#### Reiniciar el worker:
```bash
php artisan queue:restart
```

### 📊 Monitoreo

#### Verificar estado de la cola:
```bash
# Ver trabajos pendientes
php artisan tinker --execute="echo 'Pendientes: ' . DB::table('jobs')->count();"

# Ver trabajos fallidos
php artisan tinker --execute="echo 'Fallidos: ' . DB::table('failed_jobs')->count();"
```

### 🚀 Prevención

#### Para Desarrollo Local:
1. **Reiniciar el queue worker** cada vez que cambies código
2. **Usar `--max-jobs` para limitar** el número de jobs por worker:
   ```bash
   php artisan queue:work --max-jobs=100
   ```
3. **Usar `--max-time` para limitar** el tiempo de vida del worker:
   ```bash
   php artisan queue:work --max-time=3600
   ```

#### Para Producción:
Configurar Supervisor con `autorestart=true` y `stopwaitsecs=60`:

```ini
[program:compliance-queue-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/artisan queue:work --tries=5 --timeout=90 --max-time=3600
autostart=true
autorestart=true
stopwaitsecs=60
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/path/to/logs/worker.log
```

### 🔗 Referencias
- [Laravel Queue Workers](https://laravel.com/docs/queues#running-the-queue-worker)
- [Supervisor Configuration](https://laravel.com/docs/queues#supervisor-configuration)

---

**Última actualización:** 20 de octubre de 2025
