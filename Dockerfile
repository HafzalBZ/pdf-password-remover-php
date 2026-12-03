FROM php:8.3-cli-bookworm
USER root
RUN apt-get update && apt-get install -y --no-install-recommends qpdf && rm -rf /var/lib/apt/lists/*
WORKDIR /app
COPY . .

CMD ["sh", "test.sh"]
