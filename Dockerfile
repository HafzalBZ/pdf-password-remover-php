FROM php:8.3-cli-bookworm
USER root
RUN ! command -v qpdf
WORKDIR /app
COPY . .

CMD ["sh", "test.sh"]
