services:
  - type: web
    name: navcom
    env: docker
    dockerfilePath: ./Dockerfile
    autoDeploy: true
    plan: free
    ports:
      - port: 10000
        protocol: tcp
