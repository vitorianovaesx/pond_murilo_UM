# Cluster Kubernetes com Escalabilidade (HPA) - PHP + Apache

Aplicação PHP simples servida por Apache, empacotada em Docker e implantada em Kubernetes com escalabilidade automática via Horizontal Pod Autoscaler (HPA). O cluster pode ser criado com `kind` ou `minikube`.

## Estrutura

```
app/
  Dockerfile
  public/index.php
k8s/
  deployment-service.yaml
  hpa.yaml
```

## Pré-requisitos

- Docker
- kubectl
- kind ou minikube

## Passo a passo

1) Criar o cluster

- Kind:
```
kind create cluster --name hpa-cluster
```

- Minikube:
```
minikube start
```

2) Instalar o Metrics Server

```
kubectl apply -f https://github.com/kubernetes-sigs/metrics-server/releases/latest/download/components.yaml
```

3) Build da imagem

No diretório raiz do repositório:
```
docker build -t php-apache:local ./app
```

Se usar kind, carregue a imagem no cluster:
```
kind load docker-image php-apache:local --name hpa-cluster
```

4) Aplicar manifests

```
kubectl apply -f k8s/
```

5) Verificação

```
kubectl get pods
kubectl get svc
kubectl get hpa
```

6) Acesso à aplicação

- Com NodePort (Service já é NodePort):
  - Descobrir a porta: `kubectl get svc app-php-svc`
  - Se for kind, descubra o IP do nó:
```
docker inspect -f '{{range .NetworkSettings.Networks}}{{.IPAddress}}{{end}}' hpa-cluster-control-plane
```
  - Acessar:
```
curl "http://IP_DO_CLUSTER:PORTA/public/index.php"
```

7) Gerar carga para acionar o HPA

Usando o próprio endpoint para simular CPU por 200ms na requisição:
```
ab -c 50 -t 120 "http://IP_DO_CLUSTER:PORTA/public/index.php?carga_ms=200"
```

8) Acompanhar métricas e escala

```
kubectl top pods
kubectl get hpa -w
kubectl get pods -w
```

## Observações

- O HPA (`k8s/hpa.yaml`) está configurado para escalar entre 2 e 10 réplicas quando a utilização média de CPU ultrapassar 60%.
- Ajuste `requests/limits` no Deployment conforme sua máquina para facilitar o disparo do HPA.

## Limpeza

```
kubectl delete -f k8s/
kind delete cluster --name hpa-cluster # se estiver usando kind
```

## Resultados

Os resultados do teste de carga e do comportamento do HPA estão documentados em `docs/RESULTADOS.md`.

## Licença

Uso educacional.

