FROM node:20-alpine

# Set working directory
WORKDIR /app

# Copy package files
COPY package*.json ./

# Install dependencies
RUN npm ci

# Copy project files
COPY . .

# Expose port
EXPOSE 3000

# Development command (hot reload enabled) - Nuxt 4
CMD ["npm", "run", "dev", "--", "--host", "0.0.0.0"]
