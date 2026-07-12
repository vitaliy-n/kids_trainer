FROM node:22-alpine

WORKDIR /var/www/frontend

COPY package*.json ./
RUN npm ci

COPY . .
RUN npm run build
