# Resultados do Teste de Carga e HPA

## Ambiente
- Cluster: Minikube (driver Podman, containerd) — Kubernetes v1.30.0
- Métricas: metrics-server habilitado
- Imagem: `php-apache:local` (construída via `minikube image build`)
- Deployment: `app-php-deploy` (2 réplicas iniciais)
- HPA: `app-php-hpa` (CPU alvo 60%, 2–10 réplicas)

## Metodologia
- Exposição via `kubectl port-forward svc/app-php-svc 8080:80`
- Carga com ApacheBench:
  - Execução 1: `ab -c 40 -t 120 -s 10 "http://127.0.0.1:8080/index.php?carga_ms=200"`
  - Execução 2 (mais pesada): `ab -c 120 -t 180 -s 15 "http://127.0.0.1:8080/index.php?carga_ms=1000"`
- Observabilidade: `kubectl get hpa -w` e `kubectl get pods -w` (logs em `hpa_watch.log` e `pods_watch.log` no root do repo)

## Evidências
- Durante o teste pesado, o HPA registrou picos de utilização (ex.: `cpu: 125%/60%`) e escalou até 5 réplicas, reduzindo posteriormente para 2 quando a carga cessou.
- Amostra dos registros (ver arquivos no root):
  - `hpa_watch.log` mostra transições como `REPLICAS 2 → 4 → 5` e depois redução conforme queda de CPU.
  - `pods_watch.log` lista os pods do `app-php-deploy` durante o período de teste.

## Observações
- Em ambientes com NodePort sobre Podman, o port-forward reduz falhas de conexão durante testes de alta concorrência.
- Ajustar `requests/limits` e `averageUtilization` pode facilitar disparo do HPA em máquinas mais potentes.

## Comandos úteis
- Estado do HPA: `kubectl describe hpa app-php-hpa`
- Métricas dos pods: `kubectl top pods`
- Ver recursos: `kubectl get all`
